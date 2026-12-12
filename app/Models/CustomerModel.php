<?php 
namespace App\Models;

class CustomerModel extends BaseModel
{
    protected string $csvPath;

    public function __construct()
    {
        $this->csvPath = WRITEPATH . 'data/customers.csv';
        parent::__construct();
    }
    protected $returnType       = 'object';
    protected array $allowedFields = [
        'id', //dont change

        'firstname',
        'lastname',
        'email',
        'password',
        'address',
        'contact_number',
       
        'created_at',  //dont change
         'updated_at',  //dont change
         'deleted_at' //dont change
    ];
  
}