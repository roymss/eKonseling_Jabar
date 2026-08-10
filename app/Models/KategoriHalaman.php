<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class KategoriHalaman
 * 
 * @property int $id_kategori_halaman
 * @property string $nama_kategori
 * @property string $kategori_seo
 *
 * @package App\Models
 */
class KategoriHalaman extends Model
{
	protected $table = 'kategori_halaman';
	protected $primaryKey = 'id_kategori_halaman';
	public $timestamps = false;

	protected $fillable = [
		'nama_kategori',
		'kategori_seo'
	];
}
