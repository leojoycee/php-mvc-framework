<?php
abstract class Model {
    protected static $table;
    public static function all() {
        global $db;
        return $db->query("SELECT * FROM " . static::$table)->fetchAll();
    }
}
