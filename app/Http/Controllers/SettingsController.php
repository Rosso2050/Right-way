<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SettingsController extends Controller
{
    /**
     * Display payment ways settings.
     */
    public function paymentWays()
    {
        return view('settings.payment-ways');
    }

    /**
     * Display service types settings.
     */
    public function serviceTypes()
    {
        return view('settings.service-types');
    }

    /**
     * Display expense types settings.
     */
    public function expenseTypes()
    {
        return view('settings.expense-types');
    }

    /**
     * Display allergies settings.
     */
    public function allergies()
    {
        return view('settings.allergies');
    }

    /**
     * Display surgeries settings.
     */
    public function surgeries()
    {
        return view('settings.surgeries');
    }

    /**
     * Display chronic diseases settings.
     */
    public function chronicDiseases()
    {
        return view('settings.chronic-diseases');
    }
}