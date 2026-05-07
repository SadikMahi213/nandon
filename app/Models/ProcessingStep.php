<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProcessingStep extends Model
{
    protected $fillable = [
        'processing_batch_id', 'stage', 'product_id',
        'input_quantity', 'output_quantity', 'wastage',
        'temperature', 'duration_minutes', 'performed_by',
        'notes', 'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'input_quantity' => 'decimal:2',
            'output_quantity' => 'decimal:2',
            'wastage' => 'decimal:2',
            'temperature' => 'decimal:2',
            'completed_at' => 'datetime',
        ];
    }

    public function processingBatch()
    {
        return $this->belongsTo(ProcessingBatch::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function performer()
    {
        return $this->belongsTo(User::class, 'performed_by');
    }
}
