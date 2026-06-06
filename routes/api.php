<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BlockchainController;
use App\Http\Controllers\Api\CandidateController;
use App\Http\Controllers\Api\ElectionController;
use App\Http\Controllers\Api\VoteController;
use Illuminate\Support\Facades\Route;

Route::prefix('api')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

    Route::get('/elections', [ElectionController::class, 'index']);
    Route::get('/elections/{election}', [ElectionController::class, 'show']);
    Route::get('/elections/{election}/results', [ElectionController::class, 'results']);

    Route::get('/candidates', [CandidateController::class, 'index']);
    Route::get('/candidates/{candidate}', [CandidateController::class, 'show']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/elections/{election}/vote', [VoteController::class, 'castVote']);
        Route::get('/votes/history', [VoteController::class, 'history']);
        Route::get('/votes/{vote}/receipt', [VoteController::class, 'receipt']);

        Route::get('/blockchain', [BlockchainController::class, 'index']);
        Route::get('/blockchain/{block}', [BlockchainController::class, 'show']);
        Route::get('/blockchain/verify-chain', [BlockchainController::class, 'verifyChain']);
        Route::get('/blockchain/{block}/verify', [BlockchainController::class, 'verifyBlock']);
    });
});