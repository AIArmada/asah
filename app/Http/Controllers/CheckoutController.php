<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function confirmation(Enrollment $enrollment): View
    {
        $enrollment->load('courseSession.trainingCourse');

        return view('checkout.confirmation', compact('enrollment'))
            ->with('title', 'Registration Confirmed | AI Training | Asah');
    }
}
