<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class KategoriKonsul
 * 
 * @property int $id_kategori_konsul
 * @property string $nama_kategori
 * @property string $kategori_seo
 * @property string $aktif
 * @property int $sidebar
 *
 * @package App\Models
 */
class KategoriKonsul extends Model
{
	protected $table = 'kategori_konsul';
	protected $primaryKey = 'id_kategori_konsul';
	public $timestamps = false;

	protected $casts = [
		'sidebar' => 'int'
	];

	protected $fillable = [
		'nama_kategori',
		'kategori_seo',
		'aktif',
		'sidebar'
	];
}
