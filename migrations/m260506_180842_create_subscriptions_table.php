<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%subscriptions}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%authors}}`
 */
class m260506_180842_create_subscriptions_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%subscriptions}}', [
            'id' => $this->primaryKey(),
            'author_id' => $this->integer()->notNull(),
            'phone' => $this->string(32)->notNull(),
            'created_at' => $this->integer(),
        ]);

        // creates index for column `author_id`
        $this->createIndex(
            '{{%idx-subscriptions-author_id}}',
            '{{%subscriptions}}',
            'author_id'
        );

        // add foreign key for table `{{%authors}}`
        $this->addForeignKey(
            '{{%fk-subscriptions-author_id}}',
            '{{%subscriptions}}',
            'author_id',
            '{{%authors}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // drops foreign key for table `{{%authors}}`
        $this->dropForeignKey(
            '{{%fk-subscriptions-author_id}}',
            '{{%subscriptions}}'
        );

        // drops index for column `author_id`
        $this->dropIndex(
            '{{%idx-subscriptions-author_id}}',
            '{{%subscriptions}}'
        );

        $this->dropTable('{{%subscriptions}}');
    }
}
