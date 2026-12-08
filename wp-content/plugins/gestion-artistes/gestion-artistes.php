<?php
/**
 * Plugin Name: Gestion des Artistes
 * Description: Extension permettant de gérer une liste d'artistes (nom, prénom, types) dans le back-office.
 * Version: 1.0.0
 * Author: Cédryc Ruth (+ Google Mode IA)
 * Author URI: https://ledilettante.be
 * Text Domain: gestion-artistes
 */

// Empêcher l'accès direct au fichier
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function ga_register_post_type_and_taxonomy() {
    // 1. Custom Post Type : Artiste
    $labels_artiste = array(
        'name'               => 'Artistes',
        'singular_name'      => 'Artiste',
        'menu_name'          => 'Artistes',
        'add_new'            => 'Ajouter un artiste',
        'add_new_item'       => 'Ajouter un nouvel artiste',
        'edit_item'          => 'Modifier l\'artiste',
        'new_item'           => 'Nouvel artiste',
        'view_item'          => 'Voir l\'artiste',
        'search_items'       => 'Rechercher un artiste',
        'not_found'          => 'Aucun artiste trouvé',
    );

    $args_artiste = array(
        'labels'             => $labels_artiste,
        'public'             => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'menu_icon'          => 'dashicons-groups', // Icône dans le menu
        'supports'           => array( 'thumbnail', 'editor' ), // On désactive 'title' car on utilisera Nom + Prénom
        'show_in_rest'       => true, // Compatible avec l'éditeur moderne et l'API REST
    );
    register_post_type( 'artiste', $args_artiste );

    // 2. Taxonomie : Types d'artistes
    $labels_type = array(
        'name'              => 'Types d\'artistes',
        'singular_name'     => 'Type d\'artiste',
        'search_items'      => 'Rechercher un type',
        'all_items'         => 'Tous les types',
        'edit_item'         => 'Modifier le type',
        'update_item'       => 'Mettre à jour le type',
        'add_new_item'      => 'Ajouter un nouveau type',
        'new_item_name'     => 'Nom du nouveau type',
        'menu_name'         => 'Types d\'artistes',
    );

    $args_type = array(
        'hierarchical'      => true, // Permet des cases à cocher comme les catégories
        'labels'            => $labels_type,
        'show_ui'           => true,
        'show_admin_column' => true, // Affiche la colonne directement dans la liste des artistes
        'query_var'         => true,
        'show_in_rest'      => true,
    );
    register_taxonomy( 'type_artiste', array( 'artiste' ), $args_type );
}
add_action( 'init', 'ga_register_post_type_and_taxonomy' );

// Création de la boîte personnalisée (Meta Box)
function ga_add_meta_boxes() {
    add_meta_box(
        'ga_artiste_infos',
        'Informations de l\'artiste',
        'ga_artiste_meta_box_callback',
        'artiste',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'ga_add_meta_boxes' );

// Affichage des champs HTML
function ga_artiste_meta_box_callback( $post ) {
    // Champ de sécurité (Nonce)
    wp_nonce_field( 'ga_save_artiste_data', 'ga_artiste_nonce' );

    $prenom = get_post_meta( $post->ID, '_ga_prenom', true );
    $nom    = get_post_meta( $post->ID, '_ga_nom', true );
    ?>
    <p>
        <label for="ga_prenom"><strong>Prénom :</strong></label><br>
        <input type="text" id="ga_prenom" name="ga_prenom" value="<?php echo esc_attr( $prenom ); ?>" style="width:100%; max-width:400px;" required>
    </p>
    <p>
        <label for="ga_nom"><strong>Nom :</strong></label><br>
        <input type="text" id="ga_nom" name="ga_nom" value="<?php echo esc_attr( $nom ); ?>" style="width:100%; max-width:400px;" required>
    </p>
    <?php
}

// Sauvegarde des données
function ga_save_artiste_meta( $post_id ) {
    // Vérifications de sécurité
    if ( ! isset( $_POST['ga_artiste_nonce'] ) || ! wp_verify_nonce( $_POST['ga_artiste_nonce'], 'ga_save_artiste_data' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    // Nettoyage et sauvegarde du Prénom et du Nom
    if ( isset( $_POST['ga_prenom'] ) ) {
        update_post_meta( $post_id, '_ga_prenom', sanitize_text_field( $_POST['ga_prenom'] ) );
    }
    if ( isset( $_POST['ga_nom'] ) ) {
        update_post_meta( $post_id, '_ga_nom', sanitize_text_field( $_POST['ga_nom'] ) );
    }
}
add_action( 'save_post_artiste', 'ga_save_artiste_meta' );

// 1. Mettre à jour le titre du post avec "Prénom Nom" automatiquement
function ga_auto_generate_title( $data, $postarr ) {
    if ( $data['post_type'] === 'artiste' && isset( $_POST['ga_prenom'], $_POST['ga_nom'] ) ) {
        $prenom = sanitize_text_field( $_POST['ga_prenom'] );
        $nom    = sanitize_text_field( $_POST['ga_nom'] );
        $data['post_title'] = trim( $prenom . ' ' . $nom );
    }
    return $data;
}
add_filter( 'wp_insert_post_data', 'ga_auto_generate_title', 10, 2 );

// 2. Personnaliser les colonnes de la liste dans le back-office
function ga_set_custom_columns( $columns ) {
    return array(
        'cb'                    => $columns['cb'],
        'nom'                   => 'Nom',
        'prenom'                => 'Prénom',
        'taxonomy-type_artiste' => 'Types',
        'date'                  => 'Date d\'ajout',
    );
}
add_filter( 'manage_artiste_posts_columns', 'ga_set_custom_columns' );

// 3. Remplir les colonnes avec les valeurs enregistrées
function ga_custom_column_content( $column, $post_id ) {
    if ( $column === 'nom' ) {
        echo '<strong><a href="' . get_edit_post_link( $post_id ) . '">' . esc_html( get_post_meta( $post_id, '_ga_nom', true ) ) . '</a></strong>';
    }
    if ( $column === 'prenom' ) {
        echo esc_html( get_post_meta( $post_id, '_ga_prenom', true ) );
    }
}
add_action( 'manage_artiste_posts_custom_column', 'ga_custom_column_content', 10, 2 );

// Création du shortcode [liste_artistes] avec filtres, recherche en direct et compteur
function ga_shortcode_liste_artistes( $atts ) {
    $atts = shortcode_atts( array(
        'type'  => '',
        'limit' => -1,
    ), $atts, 'liste_artistes' );

    $args = array(
        'post_type'      => 'artiste',
        'post_status'    => 'publish',
        'posts_per_page' => intval( $atts['limit'] ),
        'meta_key'       => '_ga_nom',
        'orderby'        => 'meta_value',
        'order'          => 'ASC',
    );

    if ( ! empty( $atts['type'] ) ) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'type_artiste',
                'field'    => 'slug',
                'terms'    => sanitize_text_field( $atts['type'] ),
            ),
        );
    }

    $query = new WP_Query( $args );
    $total_initial = $query->found_posts;

    $tous_les_types = get_terms( array(
        'taxonomy'   => 'type_artiste',
        'hide_empty' => true,
    ) );

    ob_start();

    if ( $query->have_posts() ) {
        ?>
        <div class="ga-annuaire-wrapper">
            <!-- Barre supérieure : Recherche + Compteur -->
            <div class="ga-outils-haut">
                <input type="search" id="ga-recherche" class="ga-recherche-input" placeholder="Rechercher un nom ou prénom...">
                <div class="ga-compteur-artistes">
                    <span id="ga-nombre-affiches"><?php echo esc_html( $total_initial ); ?></span>
                    <span id="ga-libelle-compteur"><?php echo ( $total_initial > 1 ) ? 'artistes affichés' : 'artiste affiché'; ?></span>
                </div>
            </div>

            <!-- Boutons de filtre -->
            <?php if ( empty( $atts['type'] ) && ! empty( $tous_les_types ) && ! is_wp_error( $tous_les_types ) ) : ?>
                <div class="ga-filtres-container">
                    <button type="button" class="ga-filtre-btn active" data-filtre="tous">Tous</button>
                    <?php foreach ( $tous_les_types as $type ) : ?>
                        <button type="button" class="ga-filtre-btn" data-filtre="<?php echo esc_attr( $type->slug ); ?>">
                            <?php echo esc_html( $type->name ); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Grille des artistes -->
            <div class="ga-grille-artistes">
                <?php while ( $query->have_posts() ) : $query->the_post(); 
                    $post_id     = get_the_ID();
                    $prenom      = get_post_meta( $post_id, '_ga_prenom', true );
                    $nom         = get_post_meta( $post_id, '_ga_nom', true );
                    $nom_complet = trim( $prenom . ' ' . $nom );
                    $types       = get_the_terms( $post_id, 'type_artiste' );
                    
                    $slugs_types = array();
                    if ( $types && ! is_wp_error( $types ) ) {
                        $slugs_types = wp_list_pluck( $types, 'slug' );
                    }
                ?>
                    <div class="ga-carte-artiste" 
                         data-types="<?php echo esc_attr( implode( ' ', $slugs_types ) ); ?>"
                         data-nom="<?php echo esc_attr( mb_strtolower( $nom_complet, 'UTF-8' ) ); ?>">
                        <a href="<?php echo esc_url( get_permalink() ); ?>" class="ga-carte-lien">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail( 'medium' ); ?>
                            <?php else : ?>
                                <div class="ga-placeholder-photo">Aucune photo</div>
                            <?php endif; ?>

                            <div class="ga-artiste-nom">
                                <?php echo esc_html( $nom_complet ); ?>
                            </div>

                            <?php if ( $types && ! is_wp_error( $types ) ) : 
                                $liste_types = wp_list_pluck( $types, 'name' );
                            ?>
                                <div class="ga-artiste-types">
                                    <?php echo esc_html( implode( ', ', $liste_types ) ); ?>
                                </div>
                            <?php endif; ?>
                        </a>
                    </div>
                <?php endwhile; ?>
            </div>

            <!-- Message si la recherche/filtre ne donne rien -->
            <div id="ga-aucun-resultat" class="ga-aucun-resultat">
                Aucun artiste ne correspond à votre recherche.
            </div>
        </div>
<?php
wp_reset_postdata();
} else {
    echo 'Aucun artiste à afficher pour le moment.';
}
    return ob_get_clean();
}
add_shortcode( 'liste_artistes', 'ga_shortcode_liste_artistes' );

// Affichage personnalisé de la page de profil d'un artiste
function ga_afficher_profil_artiste( $content ) {
    // Vérifier qu'on est bien sur la page unique d'un artiste dans la boucle principale
    if ( is_singular( 'artiste' ) && in_the_loop() && is_main_query() ) {
        $post_id = get_the_ID();
        $prenom  = get_post_meta( $post_id, '_ga_prenom', true );
        $nom     = get_post_meta( $post_id, '_ga_nom', true );
        $types   = get_the_terms( $post_id, 'type_artiste' );

        ob_start();
        ?>
        <style>
            .ga-profil-container {
                display: flex;
                flex-wrap: wrap;
                gap: 30px;
                margin: 20px 0;
                padding: 25px;
                background: #f9f9f9;
                border-radius: 8px;
                border: 1px solid #eaeaea;
            }
            .ga-profil-photo {
                flex: 0 0 280px;
                max-width: 100%;
            }
            .ga-profil-photo img {
                width: 100%;
                height: auto;
                border-radius: 6px;
                display: block;
            }
            .ga-profil-details {
                flex: 1;
                min-width: 250px;
            }
            .ga-profil-badges {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
                margin-bottom: 20px;
            }
            .ga-profil-badge {
                background: #222;
                color: #fff;
                padding: 4px 12px;
                border-radius: 20px;
                font-size: 0.85em;
            }
            .ga-profil-bio {
                line-height: 1.6;
                color: #333;
            }
            .ga-retour-lien {
                display: inline-block;
                margin-top: 20px;
                text-decoration: none;
                font-weight: bold;
            }
        </style>

        <div class="ga-profil-container">
            <?php if ( has_post_thumbnail( $post_id ) ) : ?>
                <div class="ga-profil-photo">
                    <?php echo get_the_post_thumbnail( $post_id, 'large' ); ?>
                </div>
            <?php endif; ?>

            <div class="ga-profil-details">
                <?php if ( $types && ! is_wp_error( $types ) ) : ?>
                    <div class="ga-profil-badges">
                        <?php foreach ( $types as $type ) : ?>
                            <span class="ga-profil-badge"><?php echo esc_html( $type->name ); ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="ga-profil-bio">
                    <?php 
                    if ( ! empty( $content ) ) {
                        echo $content; // Affiche la biographie saisie dans l'éditeur
                    } else {
                        echo '<p><em>Aucune biographie renseignée pour cet artiste.</em></p>';
                    }
                    ?>
                </div>

                <a href="javascript:history.back()" class="ga-retour-lien">&larr; Retour à la liste</a>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    return $content;
}
add_filter( 'the_content', 'ga_afficher_profil_artiste' );

// Charger les fichiers CSS et JS de l'extension
function ga_enqueue_assets() {
    wp_enqueue_style(
        'ga-style',
        plugin_dir_url( __FILE__ ) . 'assets/gestion-artistes.css',
        array(),
        '1.0.0'
    );

    wp_enqueue_script(
        'ga-script',
        plugin_dir_url( __FILE__ ) . 'assets/gestion-artistes.js',
        array(),
        '1.0.0',
        true // Charger dans le footer
    );
}
add_action( 'wp_enqueue_scripts', 'ga_enqueue_assets' );
