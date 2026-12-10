<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AdminModerationService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function __construct(private readonly AdminModerationService $moderationService) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'all');

        $query = User::query()
            ->with('university.city')
            ->orderByDesc('id');

        if ($search !== '') {
            $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search);
            $pattern = "%{$escaped}%";
            $query->where(function (Builder $q) use ($pattern): void {
                $q->whereRaw("name LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("email LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("student_id LIKE ? ESCAPE '!'", [$pattern]);
            });
        }

        if ($status === 'blocked') {
            $query->where('is_blocked', true);
        } elseif ($status === 'active') {
            $query->where('is_blocked', false);
        } else {
            $status = 'all';
        }

        $users = $query->paginate(15)->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function block(Request $request, User $user): RedirectResponse
    {
        $this->moderationService->blockUser($request->user(), $user);

        return back()->with('success', "Blocked {$user->name} and cancelled their active rides and bookings.");
    }

    public function unblock(Request $request, User $user): RedirectResponse
    {
        $this->moderationService->unblockUser($request->user(), $user);

        return back()->with('success', "Unblocked {$user->name}.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $name = $user->name;
        $this->moderationService->deleteUser($request->user(), $user);

        return back()->with('success', "Permanently deleted {$name} and their associated records.");
    }
}
