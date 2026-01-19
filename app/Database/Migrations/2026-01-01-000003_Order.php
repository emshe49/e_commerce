<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Order extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'user_id'     => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'product_name'=> ['type'=>'VARCHAR','constraint'=>255],
            'quantity'    => ['type'=>'INT','constraint'=>11],
            'total_price' => ['type'=>'DECIMAL','constraint'=>'10,2'],
            'status'      => ['type'=>'VARCHAR','constraint'=>50,'default'=>'Pending'],
            'created_at'  => ['type'=>'DATETIME','null'=>false,'default'=>date('Y-m-d H:i:s')],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('orders');
    }

    public function down()
    {
        $this->forge->dropTable('orders');
    }
}
