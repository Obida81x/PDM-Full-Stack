<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * Dashboard accounts (owner only). The last active owner can never be removed, demoted or deactivated,
 * so the dashboard can't be locked out.
 */
class UserController extends Controller
{
    // ───────── Index ─────────
    public function index()
    {
        return response()->json(User::orderBy('id')->get()->map->toPanel()->values());
    }
    // ───────── End of Index ─────────

    // ───────── Store ─────────
    public function store(UserRequest $request)
    {
        $data = $request->validated();
        // `name` is required by the table; an empty e-mail must be NULL (it is unique)
        $user = User::create(['name' => ($data['name'] ?? '') ?: $data['username'], 'email' => ($data['email'] ?? '') ?: null] + $data);

        return response()->json($user->toPanel(), 201);
    }
    // ───────── End of Store ─────────

    // ───────── Update ─────────
    public function update(UserRequest $request, User $user)
    {
        $data = $request->validated();

        $data['name'] = ($data['name'] ?? '') ?: $data['username'];
        $data['email'] = ($data['email'] ?? '') ?: null;
        if (empty($data['password'])) {
            unset($data['password']); // blank = keep the current password
        }
        if ($this->losesLastOwner($user, $data)) {
            return response()->json(['message' => 'لا يمكن إزالة صلاحية آخر مالك أو إيقافه.'], 422);
        }

        $user->update($data);

        return response()->json($user->toPanel());
    }
    // ───────── End of Update ─────────

    // ───────── Destroy ─────────
    public function destroy(Request $request, User $user)
    {
        if ($request->user()->is($user)) {
            return response()->json(['message' => 'ما بتقدر تحذف حسابك الحالي.'], 422);
        }
        if ($this->losesLastOwner($user, ['active' => false])) {
            return response()->json(['message' => 'لا يمكن حذف آخر مالك.'], 422);
        }

        $user->delete();

        return response()->noContent();
    }
    // ───────── End of Destroy ─────────

    // ───────── Helpers ─────────
    /** True when applying `$changes` would leave no active owner. */
    private function losesLastOwner(User $user, array $changes): bool
    {
        $stillOwner = ($changes['role'] ?? $user->role) === User::OWNER && ($changes['active'] ?? $user->active);

        return $user->role === User::OWNER
            && !$stillOwner
            && User::where('role', User::OWNER)->where('active', true)->where('id', '!=', $user->id)->doesntExist();
    }
    // ───────── End of Helpers ─────────
}
