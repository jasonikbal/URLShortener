<?php

class UrlModel
{
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function makeShort($longUrl)
    {
        // Check if exists
        $this->db->query("SELECT short_code FROM urls WHERE long_url = :long_url");
        $this->db->bind(':long_url', $longUrl);
        $row = $this->db->single();

        if ($row) {
            return $row->short_code;
        }

        // Generate new code
        $shortCode = substr(md5(uniqid(rand(), true)), 0, 6);

        // Insert
        $this->db->query("INSERT INTO urls (long_url, short_code) VALUES (:long_url, :short_code)");
        $this->db->bind(':long_url', $longUrl);
        $this->db->bind(':short_code', $shortCode);

        if ($this->db->execute()) {
            return $shortCode;
        } else {
            return false;
        }
    }

    public function getUrl($shortCode)
    {
        $this->db->query("SELECT long_url FROM urls WHERE short_code = :short_code");
        $this->db->bind(':short_code', $shortCode);

        $row = $this->db->single();

        if ($row) {
            // Update clicks
            $this->db->query("UPDATE urls SET clicks = clicks + 1 WHERE short_code = :short_code");
            $this->db->bind(':short_code', $shortCode);
            $this->db->execute();

            return $row->long_url;
        } else {
            return false;
        }
    }

    public function getStats($shortCode)
    {
        $this->db->query("SELECT * FROM urls WHERE short_code = :short_code");
        $this->db->bind(':short_code', $shortCode);
        return $this->db->single();
    }
}
