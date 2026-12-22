<?php

namespace App\Http\Controllers\Reminders;

use App\Actions\Reminders\GetReminderListAction;
use App\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * Controller untuk daftar pengingat kunjungan pasien.
 */
class ReminderController extends Controller
{
    /**
     * Display a listing of patients who need reminders.
     */
    public function index(GetReminderListAction $action): View
    {
        $reminders = $action->execute();

        return view('reminders.index', [
            'reminders' => $reminders,
        ]);
    }
}
