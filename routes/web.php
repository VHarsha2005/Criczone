<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\LiveScoringController;
use App\Http\Controllers\MatchController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\PointsTableController;
use App\Http\Controllers\StatisticsController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TournamentController;
use App\Http\Controllers\VenueController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{news:slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/gallery/{gallery}', [GalleryController::class, 'show'])->name('gallery.show');

/*
|--------------------------------------------------------------------------
| Guest (auth) routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Teams
    Route::resource('teams', TeamController::class);

    // Players
    Route::resource('players', PlayerController::class);

    // Venues
    Route::resource('venues', VenueController::class);

    // Matches (viewing/browsing stays open to any authenticated user)
    Route::resource('matches', MatchController::class);

    // Match officiating + live scoring — restricted to Admin and Team Manager only.
    // Add 'player' to this list here (and only here) if you want designated
    // team scorers to be able to run live scoring too.
    Route::middleware('role:admin,team_manager')->group(function () {
        Route::post('matches/{match}/toss', [MatchController::class, 'recordToss'])->name('matches.toss');
        Route::post('matches/{match}/status', [MatchController::class, 'updateStatus'])->name('matches.status');
        Route::post('matches/{match}/end-innings', [LiveScoringController::class, 'endInnings'])->name('matches.end-innings');

        Route::get('matches/{match}/live', [LiveScoringController::class, 'show'])->name('matches.live');
        Route::post('innings/{inning}/set-players', [LiveScoringController::class, 'setPlayers'])->name('innings.set-players');
        Route::post('innings/{inning}/ball', [LiveScoringController::class, 'recordBall'])->name('innings.ball');
        Route::post('innings/{inning}/swap-batsman', [LiveScoringController::class, 'swapBatsman'])->name('innings.swap-batsman');
        Route::post('innings/{inning}/change-bowler', [LiveScoringController::class, 'changeBowler'])->name('innings.change-bowler');
    });

    // Exports / printing
    Route::get('matches/{match}/scorecard/pdf', [ExportController::class, 'scorecardPdf'])->name('matches.scorecard.pdf');
    Route::get('matches/{match}/report', [ExportController::class, 'matchReport'])->name('matches.report');

    // Tournaments
    Route::resource('tournaments', TournamentController::class);
    Route::post('tournaments/{tournament}/generate-fixtures', [TournamentController::class, 'generateFixtures'])->name('tournaments.generate-fixtures');

    // Points table
    Route::get('tournaments/{tournament}/points-table', [PointsTableController::class, 'show'])->name('points.show');
    Route::get('tournaments/{tournament}/points-table/export', [PointsTableController::class, 'exportExcel'])->name('points.export');

    // Statistics
    Route::get('/statistics', [StatisticsController::class, 'index'])->name('statistics.index');

    // News management (admin/team manager)
    Route::middleware('role:admin,team_manager')->group(function () {
        Route::get('news-manage/create', [NewsController::class, 'create'])->name('news.create');
        Route::post('news-manage', [NewsController::class, 'store'])->name('news.store');
        Route::get('news-manage/{news}/edit', [NewsController::class, 'edit'])->name('news.edit');
        Route::put('news-manage/{news}', [NewsController::class, 'update'])->name('news.update');
        Route::delete('news-manage/{news}', [NewsController::class, 'destroy'])->name('news.destroy');
    });

    // Gallery management
    Route::middleware('role:admin,team_manager')->group(function () {
        Route::get('gallery-manage/create', [GalleryController::class, 'create'])->name('gallery.create');
        Route::post('gallery-manage', [GalleryController::class, 'store'])->name('gallery.store');
        Route::delete('gallery-manage/{gallery}', [GalleryController::class, 'destroy'])->name('gallery.destroy');
    });
});
