<?php

namespace Behin\SimpleWorkflowReport\Models\Core;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssemblyProductPart extends Model
{
    protected $table = 'wf_assembly_product_parts';

    protected $fillable = ['part_name', 'quantity'];

    public function assemblyProduct(): BelongsTo
    {
        return $this->belongsTo(AssemblyProduct::class, 'assembly_product_id');
    }
}
