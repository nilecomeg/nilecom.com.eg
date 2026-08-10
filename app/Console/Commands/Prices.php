<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Trip;

class Prices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:prices';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'this is made to update trips prices';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {

        $trips = Trip::all();
        foreach($trips as $trip){
            //Cairo
            Trip::where('category','First Class')->where('city1_id','1')->where('city2_id','4')->update(['price'=> '240']); 
            Trip::where('category','VIP')->where('city1_id','1')->where('city2_id','4')->update(['price'=> '340']); 
            
            Trip::where('category','First Class')->where('city1_id','4')->where('city2_id','1')->update(['price'=> '240']); 
            Trip::where('category','VIP')->where('city1_id','4')->where('city2_id','1')->update(['price'=> '340']); 
            
            //Alex
            Trip::where('city1_id','2')->where('city2_id','4')->update(['price'=> '340']); 
            Trip::where('city1_id','4')->where('city2_id','2')->update(['price'=> '340']); 
            
            Trip::where('city1_id','2')->where('city2_id','6')->update(['price'=> '380']); 
            Trip::where('city1_id','6')->where('city2_id','2')->update(['price'=> '380']);
            
            Trip::where('city1_id','2')->where('city2_id','7')->update(['price'=> '380']); 
            Trip::where('city1_id','7')->where('city2_id','2')->update(['price'=> '380']); 
        }

    }
}
