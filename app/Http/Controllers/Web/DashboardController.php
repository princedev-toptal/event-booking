<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Document;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $branchesCount = Branch::count();
        $departmentsCount = Department::count();
        $documentsCount = Document::count();
        $usersCount = User::count();

        return view('dashboard', compact('branchesCount', 'departmentsCount', 'documentsCount', 'usersCount'));
    }
}

