# Changelog plugin frigate

>**IMPORTANT**
>
>S'il n'y a pas d'information sur la mise à jour, c'est que celle-ci concerne uniquement de la mise à jour de documentation, de traduction ou de texte.

# 29/12/2026 Beta 1.6.4
- Nouvelles commandes « Son <son> » et « Son tout » sur les caméras dont la détection audio est activée dans Frigate : à 1 tant que le son est détecté (merci anthopocket). Cliquez sur « Rechercher / MAJ » pour les créer
- Debian 12 et Jeedom 4.6 minimum

# 25/12/2026 Beta 1.6.3
- Correctifs de sécurité : les médias ne sont téléchargés que depuis l'API du serveur Frigate configuré, sans redirection, avec une taille maximum (50 Mo par image, 2 Go par clip) et un contrôle de l'espace disque libre
- Le lien « SNAPSHOT LIVE » ouvert sans session Jeedom ne transmet plus à Frigate que les paramètres d'affichage de l'image, bornés
- Création d'évènement et modification de la configuration de Frigate : nom de caméra et paramètres vérifiés avant l'envoi
- Compatible avec Frigate 0.18.4 (correctif de sécurité de Frigate, sans changement pour le plugin)
- Nouvelle commande « Lien image » sur les caméras : le lien de la dernière capture manuelle, à envoyer tel quel dans une notification (voir la documentation, « Création d'une capture instantanée »)

# 21/11/2026 Beta 1.6.2
- Correctifs de sécurité
- Les liens « SNAPSHOT LIVE » changent à la mise à jour : si vous les avez copiés dans un autre plugin ou une autre application, reprenez-les dans la commande
- Les liens des médias envoyés dans les notifications expirent après la durée de suppression des évènements (réglage « Validité des liens des médias »)
- Configuration : boutons pour régénérer la clé des liens « SNAPSHOT LIVE » et pour révoquer les liens des médias déjà envoyés
- Les appels à Frigate et les commandes HTTP ont un délai maximum : un serveur ou une caméra qui ne répond pas ne bloque plus Jeedom
- JeeMate : les captures et les clips de l'historique des évènements s'affichent de nouveau
- Les commandes « Détection <objet> » et « Détection tout » ne repassent plus à 1 pour un objet immobile (voiture garée…) (merci aztazt)
- Moins de charge sur Jeedom : le nettoyage du dossier des médias ne fait plus une requête par fichier, et la récupération de plusieurs évènements n'attend plus pour chacun
- Les premiers médias d'un évènement ne sont plus supprimés par le nettoyage pendant le téléchargement de son clip
- Un cron du plugin ne démarre plus pendant qu'un autre est en cours
- Statistiques : les commandes d'utilisation CPU et mémoire des détecteurs (<détecteur>_cpu, <détecteur>_mem) existent aussi avec Frigate 0.16 et 0.17
- Les clips volumineux (caméras 2K/4K, longues détections) sont téléchargés sans saturer la mémoire de PHP : le média est enregistré et les actions s'exécutent (merci Retnuh78)

# 18/11/2026 Beta 1.6.1
- Correctif de sécurité : les snapshots, clips et aperçus des évènements ne sont plus accessibles sans connexion à Jeedom
- Les tags #snapshot#, #clip#, #thumbnail# et #preview# des actions donnent un lien signé, qui n'ouvre que son fichier
- Les commandes URL snapshot, URL clip, URL thumbnail et URL image gardent le chemin du fichier, qui ne s'ouvre plus dans un navigateur
- Les clips se lisent dans Safari et l'app iOS, et les miniatures de la page Évènements restent en cache
- Un message Jeedom prévient si le serveur web ignore la protection du dossier des médias

# 03/11/2026 Beta 1.6.0
- Debian 12 et Jeedom 4.6 minimum

# 02/11/2026 Stable 1.5.8
- Correctif de sécurité sur l'affichage des images des caméras : le lien « SNAPSHOT LIVE » change, à recopier là où il avait été copié à la main
- Correctif de sécurité sur l'affichage des évènements et des commandes de reconnaissance
- La configuration de Frigate n'est plus écrite dans le log : elle pouvait contenir des clés d'API et des mots de passe
- Correctif de sécurité sur l'enregistrement et la suppression des fichiers des évènements
- Éditeur de configuration : bibliothèque YAML mise à jour
- Les nouvelles caméras prennent le nom d'affichage défini dans Frigate (Frigate 0.17 et plus)
- « Rechercher / MAJ » ne s'arrête plus en erreur quand un équipement de la pièce par défaut porte le nom d'une caméra à un accent ou une majuscule près
- La taille maximale du dossier des médias est de nouveau respectée quand les évènements les plus anciens n'ont pas de fichier
- La récupération des évènements par le cron n'occupe plus toujours plus d'espace et de mémoire, et ne se bloque plus sur un fichier endommagé
- Un média impossible à supprimer est signalé dans le log et ne fausse plus le respect de la taille maximale
- La taille maximale des médias est vérifiée à chaque cron, et le log avertit quand les favoris la dépassent à eux seuls

# 01/10/2026 Beta 1.5.7
- Les détections ne restent plus actives après le départ de l'objet
- Logs de détection et MQTT allégés
- La réception MQTT reprend d'elle-même après une mise à jour du plugin, et le statut du démon indique si le plugin reçoit bien les messages
- Plus d'erreur à l'enregistrement de la configuration quand MQTT Manager est arrêté
- Un évènement terminé ne repasse plus en cours et garde son clip
- Un clip encore indisponible à la fin d'un évènement est récupéré au message suivant de Frigate
- Pas d'action en double quand Frigate renvoie un évènement déjà terminé
- Les évènements ne sont plus enregistrés en double, les doublons existants sont fusionnés à la mise à jour
- Un évènement en double ne perd plus ses fichiers au nettoyage de la nuit
- Un évènement resté incomplet n'est plus supprimé la nuit : il est complété auprès de Frigate
- Une activité à plusieurs objets ne laisse plus d'évènement en cours jusqu'à la nuit : chaque objet est enregistré avec ses médias, avec toujours une seule notification
- Les évènements créés par une description de l'IA sont bien supprimés après le nombre de jours configuré
- Les détections de l'équipement Events restent actives tant qu'une caméra détecte
- Les détections restées bloquées sont remises à 0 à la mise à jour
- Une action limitée à une zone ne se déclenche plus à tort pour un évènement sans zone
- Log des actions plus lisible : évènement et caméra indiqués, fautes corrigées
- Les mots de passe n'apparaissent plus dans les logs, ni au démarrage du démon, ni à l'enregistrement de la configuration de Frigate

# 30/09/2026 Beta 1.5.6
- Compatibilité avec Frigate 0.18, Frigate 0.16 minimum
- Nouvelles commandes de statut des flux vidéo de chaque caméra (Frigate 0.18)
- Nouvelles commandes pour suivre et changer le profil de Frigate (Frigate 0.18)
- Création d'évènement : nouveau paramètre pour choisir la durée enregistrée avant l'évènement (Frigate 0.18)
- Les évènements et les favoris ne sont plus perdus à la désactivation du plugin
- Les captures manuelles sont supprimées selon les mêmes règles que les évènements, les favoris sont conservés
- La position des caméras sur le panel n'est plus remplacée par « Rechercher / MAJ », les caméras sans position sont triées par nom
- Qualité par défaut des snapshots à 70 %, comme indiqué dans l'équipement
- Téléchargement des snapshots et clips autorisé pour les applications comme JeeMate
- Le snapshot final d'un évènement est bien récupéré
- Un clip déjà téléchargé ne disparaît plus de la page Events
- Correction des erreurs répétées dans le log http.error quand les fichiers d'un évènement sont absents
- Le bouton de description d'un évènement sans vidéo ouvre la capture
- Le mot de passe des commandes HTTP n'apparaît plus dans les logs
- L'identifiant et le mot de passe fonctionnent aussi pour les anciennes commandes HTTP
- Aucun évènement n'est créé quand une capture échoue
- Correction de plantages quand Frigate ne répond pas ou qu'un évènement est introuvable
- Correction de l'installation quand la base de données de Jeedom ne porte pas le nom par défaut
- Correction de la création des caméras (image et nombre de presets)
- Correction de la fréquence de rafraîchissement par défaut des caméras
- Correction du rafraîchissement de l'image en passant d'une caméra à l'autre dans la page des équipements
- Correction de l'arrêt du démon
- Correction d'une erreur d'affichage du widget quand une commande a été supprimée
- Messages du plugin traduits dans toutes les langues
- Documentation complétée

# 11/05/2026 Beta & Stable 1.5.5
- Correction de logs ERROR

# 06/05/2026 Beta & Stable 1.5.4
- nouveau bouton pour télécharger la liste des évènements (utile pour le debug dev)

# 19/04/2026 Beta 1.5.3
- Correction du put curl pour l'activation et la désactivation des caméras via API

# 13/04/2026 Beta 1.5.2
- Correction widget dashboard

# 09/04/2026 Beta 1.5.1
- Amélioration du processus de nettoyage des évènements
- Correction maj sur cron via http

# 05/04/2026 Stable 1.5.0
- Voir ci-dessous les information sur les versions Beta.

# 21/03/2026 Beta 1.4.97
- Ajout de la commande d'activation des cameras par MQTT
- Désactivation du cron pour les caméras désactivées

# 21/03/2026 Beta 1.4.96
- Nettoyage liste des évènements

# 16/03/2026 Beta 1.4.95
- Nettoyage du nom des commandes de la même façon que Jeedom
- Correction classification sub_label, j'avais mis un s (sub_labels)

# 15/03/2026 Beta 1.4.94
- Ajout pour trier les commandes (click sur le nom ou l'id)

# 15/03/2026 Beta 1.4.93
- Creation des commandes infos sur etats de classification
- Ajout des boutons on/off sur le panel

# 10/03/2026 Beta 1.4.9
- Ajout des nouvelles commandes pour la reconnaissance de la face
- Ajout des nouvelles commandes pour la reconnaissance de la plaque d'immatriculation
- Ajout des nouvelles commandes genAI
- Corrections d'un bug sur debian12 et debian13

# 09/11/2025 Beta 1.4.7
- Modification de la colonne data en DB
- Ajout de logs
- petites corrections de bugs

# 01/11/2025 Beta 1.4.6
- Ajout des commandes pour la reconnaissance de la face
- Ajout des commandes pour la reconnaissance de la plaque d'immatriculation

# 30/10/2025 Beta 1.4.5
- Ajout position sur panel (prise en compte s'il existe du réglage Frigate)
- Ajout configuration qualité et hauteur des captures
- Possibilité de convertir les captures en webp
- Checkbox pour cacher les boutons sur les templates dashboard et panel
- Le widget dashboard (et design) est reglable en hauteur et largeur librement
- Le widget panel est fixe en hauteur et largeur (435px et 315px)
- Correction de bugs (merci @t0urista)

# 22/09/2025 Stable 1.4.2
- Correction warning PHP
- Correction logs

# 12/07/2025 Stable 1.4.0
- Ajout FAQ dans la documentation

# 05/07/2025 Beta 1.3.6
- Ajout téléchargement sur double clic.

# 04/07/2025 Beta 1.3.5
- Fix erreur JS sur dashboard.
- Fix pluriel sur les évènements de plusieurs mois.
- Fix largeur colonne sur les pages events. (merci @vegeta0911)
- popup événènements esthetique.
- Ajout de la possibilité de télécharger les captures et les vidéos.

# 08/06/2025 Stable 1.3.3
- Comparaison des événènements avant récupération
- Gestion récupération 0 jours.

# 04/06/2025 Stable 1.3.2
- Ajout des variables #camera#, #score# et #top_score# dans les conditions

# 27/05/2025 Stable 1.3.1
- Correction sur nouvelle installation (bug de la 1.3.0)
- Cacher sur le dashboard ne cache pas sur le panel.

# 23/05/2025 Stable 1.3.0
- Verion Jeedom minimum 4.4
- Version Debian minimum 11

# 08/05/2025 Stable 1.2.9
- Correction d'erreur si serveur non connecté.

# 09/04/2025 Stable 1.2.5
- Ajout commande info uptime
- Ajout commande info uptimeDate

# 04/04/2025 Stable 1.2.4
- Ajout commande info description (tester quand même les actions du plugin)

# 02/04/2025 Stable 1.2.3
- Gestion de la description genAI
- Fix actions sur condition

# 21/03/2025 Beta 1.2.2
- Ajout condition pour les actions

# 20/03/2025 Beta 1.2.1
- Ajout checkbox "autoriser les actions" pour l'équipement events

# 18/03/2025 Stable 1.2.0
- Mise à jour avec toutes les corrections précèdentes.

# 18/03/2025 Beta 1.2.0
- Correction path snapshot

# 27/02/2025 Beta 1.1.9
- Ajout des stats CPU et storage

# 23/02/2025 Beta 1.1.8
- Ajout de logs frigateActions et frigateMQTT
- Corrections variable snapshot sur type update et new
- Correction URL image (voir doc si besoin de le modifier)

# 19/02/2025 Beta 1.1.7
- Gestion zone de sortie
- Correction affichage fichier de configuration frigate > 0.15

# 10/01/2025 Beta 1.1.6
- Correction erreur cronDaily mySQL

# 11/11/2024 Stable 1.1.5
- Nettoie l'URL

# 23/10/2024 Beta 1.1.3
- Ajout de la zone dans les actions
- Correction de l'exécution des actions

# 07/10/2024 Stable 1.1.2
- Verification de l'etat du serveur Frigate avant d'executer les cron

# 07/10/2024 Beta 1.1.1
- Ajout des commandes binaire pour les object detectés

# 05/10/2024 Stable 1.1.0
- Voir le détails des mises à jour précèdentes.

# 04/10/2024 Beta 1.0.6
- Correction changement valeur audio
- Mise a jour des statuts seulement si différent de la dernière

# 02/10/2024 Beta 1.0.5
- Correction erreur création des commandes audio
- Correction erreur création des commandes mqtt (valeur remise à 1)

# 01/10/2024 Beta 1.0.4
- Option pour exclure ou non les datas du backup Jeedom
- Ajout de la pause PTZ
- Ajout commande statut serveur et disponibilité serveur
- Save automatiquement le bbox sur les snapshots
- Optimisation du cron
- Correction erreur file_get_content si fichiers n'existe pas
- Correction filtre date (Firefox)
- Option pour afficher les cameras sur le panel

# 21/09/2024 Beta 1.0.3
- Option pour flux RTSP (voir documentation)
- Force le type génèrique de l'url snapshot (faites une recherche ou un save de chaque equipement)
- Correction page events vignette (clip, preview, rien)

# 17/09/2024 Beta 1.0.2
- Ajout de la variable #preview# dans les notifications
- Sur la page events, ce sera la preview au survol et plus le clip (moins lourd).
- Les filtres sont sauvegardés pour etre appliqués à la prochaine ouverture de la page events.

# 16/09/2024 Beta 1.0.1
- Correction selecteur preset sur widget
- Corrections de diverses erreur JS
- Ajout de la configuration d'un lien externe pour accèder à Frigate
- Si utilisation de MQTT les cron < 30 minutes ne seront pas lancés
- Aucune commandes infos ne sera coché historiser sur les nouvelles installations (pour les autres penser à les décocher)
- Ajout d'un wait avant la récupération des snapshots (a voir !)
- Edition du nom des commandes preset et http possible
- Correction de la checkbox d'execption de condition qui était appliqué que sur la première action

# 14/09/2024 Stable 1.0.0
- Tout ce qui est dans les betas précèdente.

# 14/09/2024 Beta 0.9.7
- Corrections d'erreur HTTP_ERROR et JS
- Bouton pour editer l'url de la commande HTTP
- Amélioration du panel
- Variable #user# et #password# si necessaire dans les commandes HTTP
- Réorganisation des commandes infos et actions
- Mise en place pour intégration automatique dans JeeMate v3
- checkbox afin d'ignorer la condition sur le declenchement d'actions

# 13/09/2024 Beta 0.9.6
- Corrections des commandes PTZ
- Ajout sur le widget des bouton PTZ
- Ajout d'un bouton pour créer des commandes HTTP (user et mot de passe à renseigner sur page caméra)

# 11/09/2024 Beta 0.9.5
- Modification sur la création des commandes.
- Commandes audio (etat, on, off et toggle) disponibles si présent dans votre configuration.
- Verification de la version Frigate une seule fois par jour (si cronDaily activé).
- Correction si nom existant ailleurs (caché ou avec maj)
- Modification Widget dashboard et mobile
- Création des commandes PTZ preset (config a faire)

# 06/09/2024 Beta 0.9.4
- Ajout commande "créer capture" (voir doc)
- Ajout Panel

# 05/09/2024 Beta 0.9.3
- Ajout du mask sur la visualisation des caméras.
- Mise à jour des snapshots lors des receptions end.
- Diverses modifications et améliorations sur la page Events.
- Récuperation de l'event sur createEvent plus rapide si mqtt pas installé.
- Traductions

# 19/08/2024 Beta 0.9.2
- Correction des actions du type "mots clés".
- Correction du filtre "type" sur l'exécution des actions.
- Correction des accents dans la création d'évènement.

# 17/08/2024 Beta 0.9.1
- Traduction Anglais, Allemand, Espagnol, Italien, Portugais. merci @mips
- Correction de l'exécution des actions.
- Nouvelle gestion pour réception des évènements MQTT (Frigate 0.14).
- Correction pour la création d'un évènement manuel.
- Amélioration de la page des évènements.

# 10/08/2024 Beta 0.9.0
- Ajout bouton et options create event.
- Corrections erreur cron isFavorite.
- Ajout d'un éditeur pour le fichier de configuration ( toutes les modifications sont à vos risques, lisez bien la documentation officielle de Frigate et faites une sauvegarde de la configuration avant ).
- Récupération des logs du serveur Frigate.
- Modification de la gestion du nettoyage des dossiers et events.
- Pleins d'autres modifications .

# 26/07/2024 Beta 0.8.2
- corrections récupération thumbnail
- Ajout bouton pour accéder aux évènements de la caméra sur le widget
- Petites corrections

# 26/07/2024 Beta 0.8.1
- corrections récupération clips et snapshots
- modification couleur boutons widget
- le dossier data n'est plus pris en compte dans les sauvegardes Jeedom

# 22/07/2024 Beta 0.8.0
- Ajout variable #thumbnail_path# et #thumbnail#
- Ajout MQTT2 dependance
- Ajout Widget dashboard et mobile
- Ajout event favoris
- Ajout commandes redémarer (équipement statistiques)
- Ajout dans les actions d'une condition d'exécution
- Création des commandes detect, snapshot et recording (start, stop, toggle)
- Bouton disponible pour créer les commandes PTZ
- Configuration du délais de refresh
- Configuration de la taille maxi du dossier de sauvegarde des snapshots et clips
- Modification visualisation snapshot
- Ajout bouton debug (fichier config)
- Ajout bouton Discord
- Ajout bouton serveur Frigate
- Multiples petites corrections

# 22/06/2024 Beta 0.7.5
- Ajout variables #time#, #event_id#, #snapshot_path# et #clip_path#
- Ajout bouton de suppression de tous les évènements (voir doc)
- Ajout popup de confirmation avant suppression

# 20/06/2024 Beta 0.7.0
- Correction bug sur création d'équipements
- Correction bugs sur affichage page Events
- Corrections bugs Cron
- Ajout d'options de filtrage page Events
- Ajout d'un lien sur les events pour aller vers la caméra et d'un lien de la caméra pour aller vers les events.
- Ajout pour les actions un champ label (soit vide, soit all, soit nom du label), pour déclencher l'action que pour un label spécifique.

# 17/06/2024 Beta 0.6.0
- Ajout de logs
- Ajout dans l'équipement Events de commandes pour activer le cron
- Modification de la configuration cron, utiliser les checkbox jeedom.
- Ajout d'options page events (merci @noodom)
- Configuration pièce par defaut

# 15/06/2024 Beta 0.5.0
- première version Beta
