<?php

use App\Http\Controllers\Admin\BlockchainExplorerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CandidateController;
use App\Http\Controllers\Admin\ElectionController;
use App\Http\Controllers\Admin\VoterController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Voter\VoteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', function () {
        return redirect()->route('admin.dashboard');
    })->name('dashboard');

    Route::prefix('admin')->name('admin.')->middleware('role:super_admin,admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('voters', VoterController::class);
        Route::post('voters/{voter}/activate', [VoterController::class, 'activate'])->name('voters.activate');
        Route::post('voters/{voter}/deactivate', [VoterController::class, 'deactivate'])->name('voters.deactivate');

        Route::resource('candidates', CandidateController::class);

        Route::resource('elections', ElectionController::class);
        Route::post('elections/{election}/open', [ElectionController::class, 'open'])->name('elections.open');
        Route::post('elections/{election}/close', [ElectionController::class, 'close'])->name('elections.close');
        Route::post('elections/{election}/add-candidate', [ElectionController::class, 'addCandidate'])->name('elections.add-candidate');
        Route::delete('elections/{election}/remove-candidate/{candidate}', [ElectionController::class, 'removeCandidate'])->name('elections.remove-candidate');

        Route::get('/blockchain', [BlockchainExplorerController::class, 'index'])->name('blockchain.index');
        Route::get('/blockchain/{block}', [BlockchainExplorerController::class, 'show'])->name('blockchain.show');
        Route::post('/blockchain/verify', [BlockchainExplorerController::class, 'verify'])->name('blockchain.verify');
        Route::post('/blockchain/{block}/verify', [BlockchainExplorerController::class, 'verifyBlock'])->name('blockchain.verify-block');
    });

    Route::prefix('voter')->name('voter.')->middleware('role:voter')->group(function () {
        Route::get('/elections', [VoteController::class, 'index'])->name('elections.index');
        Route::get('/elections/{election}', [VoteController::class, 'show'])->name('elections.show');
        Route::post('/elections/{election}/vote', [VoteController::class, 'castVote'])->name('elections.vote');
        Route::get('/votes/{vote}/receipt', [VoteController::class, 'receipt'])->name('votes.receipt');
        Route::get('/votes/history', [VoteController::class, 'history'])->name('votes.history');
    });
});