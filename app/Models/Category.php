<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


class Category extends Model 
{
  protected $table = 'table_category';
  protected $primaryKey = 'id';

  protected $fillable = [
    'name',
    'kode',
    'description',
    'type'
  ];

  protected $casts = [
    'type' => 'integer'
  ];

  public function MasterItems(): BelongsToMany
  {
   return $this->belongsToMany(
    MasterItem::class,
    'category_master_item',
    'category_id',
    'master_item_id'
   )->withTimestamps();
  }


}