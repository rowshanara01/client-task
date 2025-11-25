<?php
use App\Models\Location;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;



class SaveLocationJob implements ShouldQueue
{

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    use Queueable;

    /**
     * Create a new job instance.
     */
   // public function __construct()
    //{
    //}

    public function __construct(
        public array $locationData
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // MySQL-এ location save
            Location::create([
                'user_id' => $this->locationData['user_id'],
                'latitude' => $this->locationData['latitude'],
                'longitude' => $this->locationData['longitude'],
                'speed' => $this->locationData['speed'],
                'recorded_at' => now()
            ]);

            // User-এর last_seen update
            User::where('id', $this->locationData['user_id'])
                ->update(['last_seen' => now()]);

        } catch (\Exception $e) {
            \Log::error('SaveLocationJob failed: ' . $e->getMessage());
        }
    
    }
}
