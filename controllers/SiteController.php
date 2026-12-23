<?php

declare(strict_types=1);

namespace app\controllers;


use Yii;
use app\models\ContactForm;
use app\models\LoginForm;
use app\models\ModifierProfileForm;
use app\models\SigninForm;
use app\models\ReservationForm;
use app\models\ProposerVoyageForm;
use app\models\Produit;
use app\models\Internaute;
use app\models\Voyage;
use app\models\Reservation;
use app\models\Trajet;
use app\models\MarqueVehicule;
use app\models\TypeVehicule;
use app\models\RechercheVoyageForm;
use yii\captcha\CaptchaAction;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\base\Security;
use yii\mail\MailerInterface;
use yii\web\Controller;
use yii\web\ErrorAction;
use yii\web\Response;
use yii\web\NotFoundHttpException;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;

class SiteController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly MailerInterface $mailer,
        private readonly Security $security,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout', 'profile', 'modifier-profile', 'proposer-voyage', 'reserver-itineraire', 'action-supprimer-voyage', 'action-annuler-reservation', ],
                'rules' => [
                    [
                        'actions' => ['logout', 'profile', 'modifier-profile', 'proposer-voyage', 'reserver-itineraire', 'action-supprimer-voyage', 'action-annuler-reservation', ],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
                'denyCallback' => function ($rule, $action) {
                    return $this->redirect(['login']);
                },
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                    'reserver-itineraire' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions(): array
    {
        return [
            'error' => [
                'class' => ErrorAction::class,
            ],
            'captcha' => [
                'class' => CaptchaAction::class,
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
                'transparent' => true,
            ],
        ];
    }
    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex(): string
    {
        $recherche = new RechercheVoyageForm();

        return $this->render('index', [
            'recherche' => $recherche,
        ]);
    }

    /**
     * Login action.
     *
     * @return Response|string|array
     */
    public function actionLogin():Response|string|array
    {
        $model = new LoginForm($this->security);
        $message = "";
        $type = 'd-none';
        $load = $model->load($this->request->post());

        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            if (!Yii::$app->user->isGuest) {
                return ['redirect' => Yii::$app->user->getReturnUrl(Yii::$app->homeUrl)];
            }
            if ($load && $model->login()) {
                return ['redirect' => Yii::$app->user->getReturnUrl(Yii::$app->homeUrl)];
            }
            else if($load && !$model->login()) {
                $message = "Identifiant ou Mot de passe incorrect";
                $type = 'alert-danger';
            }
            else {
                $message = "Erreur d'authentification";
                $type = 'alert-danger';
            }
            return [
                'message' => $message,
                'type' => $type,
            ];
        } else {
            $model->password = '';
            return $this->render('login', [
                'model' => $model,
            ]);
        }
    }

    public function actionSignin(): Response|string|array
    {
        $model = new SigninForm();
        $message = "";
        $type = 'd-none';
        $model->photo = "https://img.icons8.com/user";

        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            $load = $model->load($this->request->post());
            if (!Yii::$app->user->isGuest) {
                return ['redirect' => Yii::$app->user->getReturnUrl(Yii::$app->homeUrl)];
            }
            if ($load && $model->createAccount()) {
                return ['redirect' => Yii::$app->user->getReturnUrl(Yii::$app->homeUrl)];
            }
            else if($load) {
                $message = "";
                $tousLesMessages = $model->getErrorSummary(true);
                foreach ($tousLesMessages as $mes) {
                    $message = $message. " " . $mes;
                }
                $type = 'alert-warning';
            }
            else {
                $message = "Erreur de création de compte";
                $type = 'alert-danger';
            }
            return [
                'message' => $message,
                'type' => $type,
            ];
        }
        else {
            return $this->render('signin', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout(): Response
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact(): Response|string
    {
        $model = new ContactForm();

        $contact = $model->load($this->request->post()) && $model->contact(
            $this->mailer,
            Yii::$app->params['adminEmail'],
            Yii::$app->params['senderEmail'],
            Yii::$app->params['senderName'],
        );

        if ($contact) {
            Yii::$app->session->setFlash(
                'success',
                'Thank you for contacting us. We will respond to you as soon as possible.',
            );

            return $this->refresh();
        }

        return $this->render('contact', ['model' => $model]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout(): string
    {
        return $this->render('about');
    }

    public function actionMapage($message = 'Hello World'): string
    {
        $model = new Produit();
        return $this->render('mapage', [
            'message' => $message,
            'produits' => $model->produits
        ]);
    }

    public function actionTest($pseudo = 'Fourmi', $idTrajet = 355, $idVoyage = 14, $depart = 'Amiens', $arrivee = 'Angers')
    {
        $internaute = Internaute::getUserByIdentifiant($pseudo);
        $voyagelist = Voyage::getVoyagesByTrajetId($idTrajet);
        $reservation = Reservation::getReservationsByVoyageId($idVoyage);
        $trajet = Trajet::getTrajet($depart, $arrivee);
        if ($internaute === null) {
            throw new NotFoundHttpException("L'internaute '$pseudo' n'existe pas dans la base");
        }
        if ($voyagelist === null) {
            throw new NotFoundHttpException("Aucun voyage associer à ce trajet");
        }
        if ($reservation === null) {
            throw new NotFoundHttpException("Aucune réservations associer à ce voyage");
        }
        if ($trajet === null) {
            throw new NotFoundHttpException("Aucun Trajet conpatible avec départ '$depart' et arrivee '$arrivee'");
        }
        return $this->renderPartial('test', [
            'internaute' => $internaute,
            'voyagelist' => $voyagelist,
            'reservationlist' => $reservation,
            'trajet' => $trajet
        ]);
    }

    public function actionResearch()
    {
        $recherche = new RechercheVoyageForm();
        $voyagesLibre = [];
        $voyaesTropPassager = [];
        $voyagesComplet = [];
        $correspondances = [];
        $message = '';

        if ($recherche->load(Yii::$app->request->post()) && $recherche->validate()) {
            $trajet = Trajet::findOne([
                'depart' => $recherche->depart,
                'arrivee' => $recherche->arrivee,
            ]);
            $message = 'Voyage non trouvé';
            if ($trajet !== null) {
                $voyages = Voyage::getAllVoaygesListByTrajetId($trajet->id, $recherche->nbPlace);
                $voyagesLibre = $voyages[0];
                $voyaesTropPassager = $voyages[1];
                $voyagesComplet = $voyages[2];
                if (count($voyagesLibre) + count($voyaesTropPassager) + count($voyagesComplet) > 0) {
                    $message = 'Voyage trouvé';
                } else {
                    $message = 'Aucune correspondance pour ce voyage';
                }
            }

            if ($recherche->correspondance) {
                $correspondances = Voyage::getCorrespondances(
                    $recherche->depart,
                    $recherche->arrivee,
                    $recherche->nbPlace,
                    10
                );
                if (count($correspondances) > 0) {
                    $message = 'Voyage trouvé';
                } elseif ($message === '') {
                    $message = 'Aucune correspondance trouvée';
                }
            }
        }

        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            $html = $this->renderPartial('result', [
                'recherche' => $recherche,
                'voyagesLibre' => $voyagesLibre,
                'vogaesTropPassager' => $voyaesTropPassager,
                'voyagesComplet' => $voyagesComplet,
                'correspondances' => $correspondances,
            ]);

            return [
                'html' => $html,
                'message' => $message,
                'type' => $message === 'Voyage trouvé' ? 'alert-success' : 'alert-warning',
            ];
        }

        return $this->render('research', [
            'recherche' => $recherche,
            'voyagesLibre' => $voyagesLibre,
            'vogaesTropPassager' => $voyaesTropPassager,
            'voyagesComplet' => $voyagesComplet,
            'correspondances' => $correspondances,
            'message' => $message,
        ]);
    }

    public function actionCss()
    {
        return $this->render('css');
    }

    public function actionProfile() {
        $internaute = Yii::$app->user->identity;
        $voyagelist = $internaute->voyagesObj;
        $reservationlist = $internaute->reservationsObj;
        return $this->render('profile', [
            'internaute' => $internaute,
            'voyagelist' => $voyagelist,
            'reservationlist' => $reservationlist,
        ]);
    }

    public function actionModifierProfile() {
        $internaute = Yii::$app->user->identity;
        $model = new ModifierProfileForm();

        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            $load = $model->load($this->request->post());
            if (Yii::$app->user->isGuest) {
                return ['redirect' => Url::to(['site/login'])];
            }
            if ($load && $model->modifInternaute()) {
                return ['redirect' => Url::to(['site/profile'])];
            }
            else if($load) {
                $message = "";
                $tousLesMessages = $model->getErrorSummary(true);
                foreach ($tousLesMessages as $mes) {
                    $message = $message. " " . $mes;
                }
                $type = 'alert-warning';
            }
            else {
                $message = "Erreur lors de la modification du profil";
                $type = 'alert-danger';
            }
            return [
                'message' => $message,
                'type' => $type,
            ];
        }
        $model->pseudo = $internaute->pseudo;
        $model->nom = $internaute->nom;
        $model->prenom = $internaute->prenom;
        $model->mail = $internaute->mail;
        $model->permis = $internaute->permis;
        $model->photo = $internaute->photo;
        return $this->render('modifierProfile', [
            'model' => $model,
            'internaute' => $internaute,
        ]);
    }

    public function actionVoyage(int $id): Response|string
    {
        $voyage = Voyage::findOne($id);
        if ($voyage === null) {
            throw new NotFoundHttpException("Ce voyage n'existe pas.");
        }

        $reservationForm = new ReservationForm();
        $estConducteur = false;

        if (!Yii::$app->user->isGuest) {
            $estConducteur = ( $voyage->conducteur === Yii::$app->user->id);
        }

        $reservationUtilisateur = null;
        if (!Yii::$app->user->isGuest && !$estConducteur) {
            $reservationUtilisateur = Reservation::findOne(['voyage' => $voyage->id,'voyageur' => Yii::$app->user->id,]);
        }

        if (!Yii::$app->user->isGuest && !$estConducteur && $this->request->isPost) {
            if ($reservationForm->load($this->request->post()) && $reservationForm->enregistrer($voyage, Yii::$app->user->id)) {
                return $this->refresh();
            }
        }

        $voyage->refresh();
        $placesRestantes = $voyage->getNbPlacesRestantes();
        $coutUnitaire = $voyage->getCoutTotal(1);

        return $this->render('voyage', [
            'voyage' => $voyage,
            'trajet' => $voyage->trajetObj,
            'conducteur' => $voyage->internauteObj,
            'vehicule' => $voyage->marqueVehiculeObj,
            'typeVehicule' => $voyage->typeVehiculeObj,
            'reservations' => $voyage->reservationsObj,
            'placesRestantes' => $placesRestantes,
            'coutUnitaire' => $coutUnitaire,
            'estConducteur' => $estConducteur,
            'reservationForm' => $reservationForm,
            'reservationUtilisateur' => $reservationUtilisateur,
        ]);
    }

    public function actionProposerVoyage(): Response|string|array
    {
        $model = new ProposerVoyageForm();
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            $load = $model->load($this->request->post());
            if ($load) {
                $voyage = $model->proposer( Yii::$app->user->id);
                if ($voyage !== null) {
                    return ['redirect' => Url::to(['site/voyage', 'id' => $voyage->id])];
                }
                $message = '';
                foreach ($model->getErrorSummary(true) as $mes) {
                    $message .= ' ' . $mes;
                }
                return [
                    'message' => trim($message) !== '' ? trim($message) : 'Informations invalides',
                    'type' => 'alert-warning',
                ];
            }

            return [
                'message' => 'Erreur lors de la proposition du voyage',
                'type' => 'alert-danger',
            ];
        }

        $marques = ArrayHelper::map(MarqueVehicule::find()->all(), 'id', 'marquev');
        $types = ArrayHelper::map(TypeVehicule::find()->all(), 'id', 'typev');
        return $this->render('proposerVoyage', [
            'model' => $model,
            'marques' => $marques,
            'types' => $types,
        ]);
    }

    public function actionReserverItineraire(): Response
    {
        $ids = $this->request->post('ids', []);
        $nbPlace = $this->request->post('nbPlace', 1);

        if (!is_array($ids) || empty($ids)) {
            Yii::$app->session->setFlash('warning', 'Aucun trajet sélectionné');
            return $this->redirect(['site/research']);
        }

        $voyages = [];
        foreach ($ids as $id) {
            $voyage = Voyage::findOne($id);
            if ($voyage === null) {
                Yii::$app->session->setFlash('danger', "L'un des voyages de l'itinéraire n'existe pas");
                return $this->redirect(['site/research']);
            }
            $voyages[] = $voyage;
        }

        $reservationForm = new ReservationForm();
        $reservationForm->nbPlaces = $nbPlace;

        if ($reservationForm->enregistrerItineraire($voyages, Yii::$app->user->id)) {
            Yii::$app->session->setFlash('success', 'Toutes les étape de votre itinéraire ont bien été réservé');
            return $this->redirect(['site/profile']);
        }

        $erreurs = $reservationForm->getErrorSummary(true);
        $messageErreur = !empty($erreurs) ? implode(' ', $erreurs) : 'Ipmossible de réserver cet itinéraire';
        Yii::$app->session->setFlash('warning', $messageErreur);

        return $this->redirect(['site/research']);
    }

    public function actionSupprimerVoyage(int $id): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isAjax || !Yii::$app->request->isPost) {
            return [
                'message' => 'Requete invalide',
                'type' => 'alert-danger',
            ];
        }

        $voyage = Voyage::findOne($id);
        if ($voyage === null) {
            return [
                'message' => 'Voyage introuvable',
                'type' => 'alert-danger',
            ];
        }

        if ($voyage->conducteur !== Yii::$app->user->id) {
            return [
                'message' => 'Action non autorisée',
                'type' => 'alert-danger',
            ];
        }

        if (!$voyage->supprimerAvecReservations()) {
            return [
                'message' => 'Impossible de supprimer ce voyage.',
                'type' => 'alert-warning',
            ];
        }

        return [
            'redirect' => Url::to(['site/profile']),
        ];
    }
    public function actionAnnulerReservation(int $id): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isAjax || !Yii::$app->request->isPost) {
            return [
                'message' => 'Requete invalide',
                'type' => 'alert-danger',
            ];
        }

        $reservation = Reservation::findOne($id);
        if ($reservation === null) {
            return [
                'message' => 'Réservation introuvable',
                'type' => 'alert-danger',
            ];
        }

        if ($reservation->voyageur !== Yii::$app->user->id) {
            return [
                'message' => 'Action non autorisée',
                'type' => 'alert-danger',
            ];
        }

        if (!$reservation->annuler()) {
            return [
                'message' => "Impossible d'annuler cette réservation",
                'type' => 'alert-warning',
            ];
        }

        return [
            'redirect' => Url::to(['site/profile']),
        ];
    }
}

