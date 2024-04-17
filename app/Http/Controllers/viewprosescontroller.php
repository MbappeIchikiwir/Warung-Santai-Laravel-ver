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

class viewprosescontroller extends Controller
{

    private $tanggal;

    public function __construct()
    {
        $this->tanggal = Carbon::now()->toDateString();
    }

    public function vprosespayments()
    {
        return view('proses/payments', ['tgl' => $this->tanggal]);
    }

    public function vprosesitems()
    {
        return view('proses/items', ['tgl' => $this->tanggal]);
    }
    public function vprosescategories()
    {
        return view('proses/categories', ['tgl' => $this->tanggal]);
    }
}
