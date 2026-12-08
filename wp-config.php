<?php
/**
 * La configuration de base de votre installation WordPress.
 *
 * Ce fichier contient les réglages de configuration suivants : réglages MySQL,
 * préfixe de table, clés secrètes, langue utilisée, et ABSPATH.
 * Vous pouvez en savoir plus à leur sujet en allant sur
 * {@link https://fr.wordpress.org/support/article/editing-wp-config-php/ Modifier
 * wp-config.php}. C’est votre hébergeur qui doit vous donner vos
 * codes MySQL.
 *
 * Ce fichier est utilisé par le script de création de wp-config.php pendant
 * le processus d’installation. Vous n’avez pas à utiliser le site web, vous
 * pouvez simplement renommer ce fichier en "wp-config.php" et remplir les
 * valeurs.
 *
 * @link https://fr.wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Réglages MySQL - Votre hébergeur doit vous fournir ces informations. ** //
/** Nom de la base de données de WordPress. */
define( 'DB_NAME', 'wordpress' );

/** Utilisateur de la base de données MySQL. */
define( 'DB_USER', 'root' );

/** Mot de passe de la base de données MySQL. */
define( 'DB_PASSWORD', '' );

/** Adresse de l’hébergement MySQL. */
define( 'DB_HOST', 'localhost' );

/** Jeu de caractères à utiliser par la base de données lors de la création des tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** Type de collation de la base de données.
  * N’y touchez que si vous savez ce que vous faites.
  */
define('DB_COLLATE', '');

/**#@+
 * Clés uniques d’authentification et salage.
 *
 * Remplacez les valeurs par défaut par des phrases uniques !
 * Vous pouvez générer des phrases aléatoires en utilisant
 * {@link https://api.wordpress.org/secret-key/1.1/salt/ le service de clés secrètes de WordPress.org}.
 * Vous pouvez modifier ces phrases à n’importe quel moment, afin d’invalider tous les cookies existants.
 * Cela forcera également tous les utilisateurs à se reconnecter.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         '~7a5*!6:y}9;L*(W[ZtQYkZAsK3TkK%4,-(:.(Fa}`rhp8oQ&!3;,xRhKqpY.KLY' );
define( 'SECURE_AUTH_KEY',  'M53YASJG-]7$D^-Hhg{/o3cysFeSx<TLX&ku|_*`.^rUQSkJcS3@7t/0J37@$Kbw' );
define( 'LOGGED_IN_KEY',    ',mv;Z[_Ei9B`y_v|VBum1:S?b.}qB*[GI[&!% -i!OHYN[oW:hLjU1gUq Kr;zm1' );
define( 'NONCE_KEY',        '0UlbUv~9ms;vS>3*koH0sbIBoFh]Th&(w[wQlTF^c~tu=_y`p;+7y..682WiRCN1' );
define( 'AUTH_SALT',        'Xhfkw2YM`[7zVG|wnKzm,_0@STj9Ivt%mcoN6.GS887=3H@wU!9j3:~-6qZ[(#q9' );
define( 'SECURE_AUTH_SALT', 'A)IW+Jo2UT_sf0u4fW;|>*81_?!gR Lzh,sYo,q,%r#lY+TfMUVg/{S-v20h({<W' );
define( 'LOGGED_IN_SALT',   'wT3^Y?XirMa4]^R%9$qiQ9:2p&6 &j]i#/8KsnTXQsuN)kt&a}i&],j<Z9]kPauo' );
define( 'NONCE_SALT',       'UQ0k^ej+%3o{-Ga[RhUUnJi@Xxjn3JRTobYo]yX?3z,ttLLOpUYW_Db,[ e>(15Z' );
/**#@-*/

/**
 * Préfixe de base de données pour les tables de WordPress.
 *
 * Vous pouvez installer plusieurs WordPress sur une seule base de données
 * si vous leur donnez chacune un préfixe unique.
 * N’utilisez que des chiffres, des lettres non-accentuées, et des caractères soulignés !
 */
$table_prefix = 'wp_';

/**
 * Pour les développeurs et développeuses : le mode déboguage de WordPress.
 *
 * En passant la valeur suivante à "true", vous activez l’affichage des
 * notifications d’erreurs pendant vos essais.
 * Il est fortement recommandé que les développeurs et développeuses d’extensions et
 * de thèmes se servent de WP_DEBUG dans leur environnement de
 * développement.
 *
 * Pour plus d’information sur les autres constantes qui peuvent être utilisées
 * pour le déboguage, rendez-vous sur la documentation.
 *
 * @link https://fr.wordpress.org/support/article/debugging-in-wordpress/
 */
define('WP_DEBUG', false);

/* C’est tout, ne touchez pas à ce qui suit ! Bonne publication. */

/** Chemin absolu vers le dossier de WordPress. */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');

/** Réglage des variables de WordPress et de ses fichiers inclus. */
require_once(ABSPATH . 'wp-settings.php');
