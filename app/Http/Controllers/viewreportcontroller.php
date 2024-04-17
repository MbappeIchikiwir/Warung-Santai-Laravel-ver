<?php

namespace App\Http\Controllers;

use App\Helpers\TelegramHelper;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Redis;
use App\Jobs\syncdtsdpgsk;
use App\Jobs\syncdtsdpjpn;
use App\Jobs\syncdtsdpsda;
use Carbon\Carbon;

class viewreportcontroller extends Controller
{

    private $tanggal;

    public function __construct()
    {
        $this->tanggal = Carbon::now()->toDateString();
    }

    public function vreportpayments()
    {
        return view('report/payments', ['tgl' => $this->tanggal]);
    }

    public function vreportitems()
    {
        return view('report/items', ['tgl' => $this->tanggal]);
    }

    public function vreportcategories()
    {
        return view('report/categories', ['tgl' => $this->tanggal]);
    }

    public function vreportcheckouts()
    {
        return view('report/checkouts', ['tgl' => $this->tanggal]);
    }

    public function vreportcheckoutsdisc()
    {
        return view('report/checkoutsdisc', ['tgl' => $this->tanggal]);
    }
}
