<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Identita
 * 
 * @property int $id_identitas
 * @property string $nama_website
 * @property string $email
 * @property string $url
 * @property string $facebook
 * @property string $rekening
 * @property string $no_telp
 * @property string $meta_deskripsi
 * @property string $meta_keyword
 * @property string $favicon
 * @property string $maps
 *
 * @package App\Models
 */
class Identita extends Model
{
	protected $table = 'identitas';
	protected $primaryKey = 'id_identitas';
	public $timestamps = false;

	protected $fillable = [
		'nama_website',
		'email',
		'url',
		'facebook',
		'rekening',
		'no_telp',
		'meta_deskripsi',
		'meta_keyword',
		'favicon',
		'maps'
	];
}
