<?php

namespace Behin\SimpleWorkflowReport\Models\Core;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AssemblyProduct extends Model
{
    protected $table = 'wf_assembly_products';

    protected $fillable = ['name'];

    public function parts(): HasMany
    {
        return $this->hasMany(AssemblyProductPart::class, 'assembly_product_id');
    }
}
