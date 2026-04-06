file { '/var/www/html/phpinfo.php':
  source => '/home/baig0032/mb_inet4031_puppet_lab9/phpinfo.php',
  notify  => Service['apache2'],
  require => [Package['apache2']]

}
