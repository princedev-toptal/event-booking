<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BranchController;
use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\DocumentController;
use App\Http\Controllers\Api\DocumentTypeController;
use App\Http\Controllers\Api\FolderController;
use App\Http\Controllers\Api\PermissionController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\ShelfController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\UserRoleController;
use Illuminate\Support\Facades\Route;

Route::middleware('api')->group(function () {
    Route::prefix('{version}')->middleware('verify.version')->group(function () {
        Route::prefix('auth')->group(function () {
            Route::post('register', [AuthController::class, 'register']);
            Route::post('login', [AuthController::class, 'login']);
            Route::post('refresh-token', [AuthController::class, 'refresh']);
            Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
            Route::post('reset-password', [AuthController::class, 'resetPassword']);
            Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
        });

        Route::post('document/upload/webhook', [DocumentController::class, 'handleWebhook']);

        Route::middleware('auth:sanctum')->group(function () {
            Route::get('user/me', [UserController::class, 'me']);

            Route::middleware('role:SUPER_ADMIN')->group(function () {
                Route::get('branch', [BranchController::class, 'index']);
                Route::post('branch', [BranchController::class, 'store']);
                Route::get('branch/{branch}', [BranchController::class, 'show']);
                Route::patch('branch/{branch}', [BranchController::class, 'update']);
            });

            Route::middleware('role:SUPER_ADMIN,BRANCH_ADMIN')->group(function () {
                Route::get('department', [DepartmentController::class, 'index']);
                Route::post('department', [DepartmentController::class, 'store']);
                Route::get('department/{department}', [DepartmentController::class, 'show']);
                Route::patch('department/{department}', [DepartmentController::class, 'update']);
            });

            Route::middleware('role:SUPER_ADMIN,BRANCH_ADMIN,DEPARTMENT_ADMIN')->group(function () {
                Route::post('role', [RoleController::class, 'store']);
                Route::post('permission', [PermissionController::class, 'store']);
                Route::post('shelf', [ShelfController::class, 'store']);
                Route::patch('shelf/{shelf}', [ShelfController::class, 'update']);
                Route::get('shelf', [ShelfController::class, 'index']);
                Route::get('shelf/{shelf}', [ShelfController::class, 'show']);

                Route::post('folder', [FolderController::class, 'store']);
                Route::patch('folder/{folder}', [FolderController::class, 'update']);
                Route::get('folder', [FolderController::class, 'index']);
                Route::get('folder/{folder}', [FolderController::class, 'show']);

                Route::post('user-role', [UserRoleController::class, 'store']);
            });

            Route::get('document-type', [DocumentTypeController::class, 'index']);
            Route::post('document-type', [DocumentTypeController::class, 'store']);
            Route::get('document-type/{documentType}', [DocumentTypeController::class, 'show']);
            Route::patch('document-type/{documentType}', [DocumentTypeController::class, 'update']);

            Route::post('document', [DocumentController::class, 'createUpload']);
        });
    });
});

