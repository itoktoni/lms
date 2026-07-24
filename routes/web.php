<?php

use App\Http\Controllers\Api\MediaController;
use App\Http\Controllers\DashboardController;
use App\Models\Notification;
use Buki\AutoRoute\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

Route::get('/', [\App\Http\Controllers\PublicController::class, 'index'])->name('home');

Route::middleware('auth')->post('/centrifugo/token', function (Request $request) {
    if (!config('langkahkecil.notification_enable')) {
        return response()->json(['token' => 'disabled']);
    }

    $centrifugo = app(\App\Services\CentrifugoService::class);
    $user = Auth::user();

    if ($request->input('channel')) {
        return response()->json([
            'token' => $centrifugo->generateSubscriptionToken((string) $user->id, $request->input('channel')),
        ]);
    }

    return response()->json([
        'token' => $centrifugo->generateConnectionToken((string) $user->id),
    ]);
});
Route::middleware(['auth', 'verified', 'access'])->group(function () {

    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::auto('/user', 'UsersController', ['name' => 'user']);

    // CMS Routes
    Route::auto('/cms/type', 'Cms\TypeController', ['name' => 'cms-type']);
    Route::auto('/cms/content-type', 'Cms\ContentTypeController', ['name' => 'content-type']);
    Route::auto('/cms/field', 'Cms\FieldController', ['name' => 'field']);
    Route::auto('/cms/custom-field', 'Cms\CustomFieldController', ['name' => 'custom-field']);
    Route::auto('/cms/field-group', 'Cms\FieldGroupController', ['name' => 'field-group']);
    Route::auto('/cms/section', 'Cms\SectionController', ['name' => 'section']);
    Route::auto('/cms/content', 'Cms\ContentController', ['name' => 'content']);
    Route::auto('/cms/content-entry', 'Cms\ContentEntryController', ['name' => 'content-entry']);
    Route::auto('/cms/category', 'Cms\CategoryController', ['name' => 'category']);
    Route::auto('/cms/tag', 'Cms\TagController', ['name' => 'tag']);
    Route::auto('/cms/menu', 'Cms\MenuController', ['name' => 'menu']);

    // Section HTML API (AJAX section loading)
    Route::get('api/section/{section}/html', [\App\Http\Controllers\Cms\ContentController::class, 'getSectionHtml'])->name('api.section.html');

    // Media API Routes
    Route::prefix('api/media')->group(function () {
        Route::get('/', [MediaController::class, 'index']);
        Route::post('/upload', [MediaController::class, 'upload']);
        Route::delete('/{media}', [MediaController::class, 'destroy']);
    });

    Route::prefix('notifications-web')->group(function () {
        Route::get('/', function (Request $request) {
            $notifications = Notification::where('user_id', Auth::id())
                ->orderByDesc('created_at')
                ->limit($request->input('limit', 50))
                ->get();

            $unreadCount = Notification::where('user_id', Auth::id())
                ->where('read', false)
                ->count();

            return response()->json([
                'notifications' => $notifications->map(fn ($n) => [
                    'id' => $n->id,
                    'icon' => $n->icon,
                    'iconColor' => $n->icon_color,
                    'title' => $n->title,
                    'body' => $n->body,
                    'url' => $n->url,
                    'type' => $n->type,
                    'read' => $n->read,
                    'time' => $n->created_at?->diffForHumans() ?? '',
                    'created_at' => $n->created_at->toIso8601String(),
                ]),
                'unread_count' => $unreadCount,
            ]);
        });

        Route::put('/{id}/read', function (int $id) {
            $notification = Notification::where('user_id', Auth::id())->findOrFail($id);
            $notification->update(['read' => true]);

            return response()->json(['message' => 'Marked as read']);
        });

        Route::put('/read-all', function () {
            Notification::where('user_id', Auth::id())
                ->where('read', false)
                ->update(['read' => true]);

            return response()->json(['message' => 'All marked as read']);
        });
    });
});

require __DIR__.'/settings.php';
