<?php namespace App\Models;

use CodeIgniter\Model;

class DocumentModel extends Model
{
	protected $table = 'tb_doc_documents';
	protected $primaryKey = 'id';
	protected $returnType = 'array';
	protected $allowedFields = [
		'title','official_id','fiscal_year','category_id','filename','original_name','mime','size','description','uploaded_by','created_at','updated_at'
	];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

	// รวมข้อมูลหมวดหมู่
	public function withCategory()
	{
		return $this->select('tb_doc_documents.*, tb_doc_categories.name as category_name, tb_doc_categories.slug as category_slug')
			->join('tb_doc_categories','tb_doc_categories.id = tb_doc_documents.category_id','left');
	}

	// ค้นหาเบื้องต้นตาม title
	public function search($q = null)
	{
		if (empty($q)) return $this;
		return $this->like('title', $q);
	}
}
