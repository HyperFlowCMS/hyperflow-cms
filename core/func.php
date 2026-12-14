<?php
defined('HyperFlow') or die('Выявлена попытка взлома!');

class func
{
  public function fMail($email)
  {
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
      return $email;
    }
    return false;
  }

  public function validateSlug($slug)
  {
    if (preg_match('/^[a-z0-9-]+$/', $slug)) {
      return $slug;
    }
    return false;
  }
}
