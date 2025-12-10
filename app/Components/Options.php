<?php
namespace App\Components;


class Options{
    private $data;
    private $htmlSelect = '';

    public function __construct($data){
        $this->data = $data;
    }


    public function categoryOptions(){
        foreach ($this->data as $value){     
               $this->htmlSelect .= "<option value='".$value['id']."'>".$value['name']."</option>";
        }
        return $this->htmlSelect;
    }

    public function statusOptions(){
        foreach ($this->data as $value){     
               $this->htmlSelect .= "<option value='".$value['id']."'>".$value['name']."</option>";
        }
        return $this->htmlSelect;
    }

    public function UnitOptions(){
        foreach ($this->data as $value){     
               $this->htmlSelect .= "<option value='".$value['id']."'>".$value['unit_name']."</option>";
        }
        return $this->htmlSelect;
    }

    public function SupplierOptions(){
        foreach ($this->data as $value){     
               $this->htmlSelect .= "<option value='".$value['id']."'>".$value['supplier_name']."</option>";
        }
        return $this->htmlSelect;
    }

    
}