<?php

namespace App\Jobs;

use App\Http\Response\Response;
use App\Models\ProductDraft;
use App\Models\ProductPublished;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProductPublishJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $draftId;
    protected $created_by_id;

    public function __construct($draftId, $created_by_id)
    {
        $this->draftId = $draftId;
        $this->created_by_id = $created_by_id;
    }

    public function handle(): void
    {
        try {
            $draft = ProductDraft::find($this->draftId);

            if (!$draft) {
                Log::warning("Draft not found for ID: " . $this->draftId);
                return;
            }

            Log::info("CreatedById".$this->created_by_id);
            
            ProductPublished::create([
                'name'    => $draft->name,
                'ws_code'         => $draft->ws_code,
                'category_id'     => $draft->category_id,
                'product_draft_id'   => $this->draftId,
                'combination'     => $draft->combination,
                'is_assured'      => $draft->is_assured,
                'is_live'         => $draft->is_live,
                'is_disconnected' => $draft->is_discontinued,
                'is_active'       => $draft->is_active,
                'created_by_id'   => $this->created_by_id,
            ]);
            
            info("Published product created for draft ID: " . $this->draftId);
        } catch (Exception $e) {
            info("Error in publishing product: " . $e->getMessage());
            throw new Exception("Failed to publish product for draft ID: " . $this->draftId);
        }
        

    }
}