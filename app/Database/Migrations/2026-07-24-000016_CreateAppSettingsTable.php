<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAppSettingsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'key'   => ['type' => 'VARCHAR', 'constraint' => 50],
            'value' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->addKey('key', true);
        $this->forge->createTable('app_settings');

        $this->db->table('app_settings')->insert(['key' => 'jenjang', 'value' => 'SMP']);
    }

    public function down()
    {
        $this->forge->dropTable('app_settings');
    }
}
