<?php
/**
 * Redirecciona automáticamente a la carpeta public
 * Esto mantiene la estructura de Laravel 10 funcionando en cPanel/Virtualmin
 */
header('Location: public/');
exit;
