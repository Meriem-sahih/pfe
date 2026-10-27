<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\Trip;
use Illuminate\Database\Seeder;

class TravelSeeder extends Seeder
{
    public function run(): void
    {
        $destinations = [
            [
                'name' => 'Chine',
                'slug' => 'chine',
                'description' => 'Découvrez la culture, les paysages et les monuments historiques de la Chine.',
                'is_active' => true,
                'image' => 'public/images/chine/Beijing.jpg',
            ],
            [
                'name' => 'France',
                'slug' => 'france',
                'description' => 'Explorez les villes historiques, les monuments et les paysages de France.',
                'is_active' => true,
                'image' => 'public/images/france/paris.jpg',
            ],
            [
                'name' => 'Suisse',
                'slug' => 'suisse',
                'description' => 'Découvrez les Alpes, les lacs et les magnifiques villes suisses.',
                'is_active' => true,
                'image' => 'public/images/Suisse/Lucerne.jpg',
            ],
            [
                'name' => 'Turquie',
                'slug' => 'turquie',
                'description' => 'Explorez les villes historiques, les plages et les paysages de Turquie.',
                'is_active' => true,
                'image' => 'public/images/turquie/istanbul.jpg',
            ],
        ];

        $destinationModels = [];

        foreach ($destinations as $data) {
            $destinationModels[$data['slug']] = Destination::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }

        $trips = [
            // TURQUIE
            [
                'destination' => 'turquie',
                'title' => 'Découverte d’Istanbul',
                'description' => 'Un séjour pour découvrir les monuments historiques, les quartiers traditionnels et le Bosphore.',
                'duration_days' => 7,
                'price_per_person' => 4500,
                'departure_date' => '2027-03-10',
                'return_date' => '2027-03-16',
                'capacity' => 20,
                'program' => "Jour 1 : Arrivée à Istanbul et installation à l’hôtel.\nJour 2 : Visite de Sainte-Sophie et de la Mosquée Bleue.\nJour 3 : Découverte du palais de Topkapi.\nJour 4 : Promenade au Grand Bazar et au marché aux épices.\nJour 5 : Croisière sur le Bosphore.\nJour 6 : Découverte des quartiers traditionnels et temps libre.\nJour 7 : Départ.",
                'included_services' => 'Hébergement, petits-déjeuners et transferts prévus au programme.',
                'excluded_services' => 'Billets d’avion, repas non mentionnés, dépenses personnelles et activités optionnelles.',
                'accommodation' => 'Hôtel touristique à Istanbul, selon disponibilité.',
                'transport' => 'Transferts prévus au programme et déplacements touristiques.',
                'image' => 'public/images/turquie/istanbul.jpg',
            ],
            
            [
                'destination' => 'turquie',
                'title' => 'Istanbul et Antalya',
                'description' => 'Un voyage combinant la découverte culturelle d’Istanbul et la côte méditerranéenne d’Antalya.',
                'duration_days' => 10,
                'price_per_person' => 6800,
                'departure_date' => '2027-04-05',
                'return_date' => '2027-04-14',
                'capacity' => 18,
                'program' => "Jour 1 : Arrivée à Istanbul.\nJour 2 : Visite des monuments historiques.\nJour 3 : Découverte du Grand Bazar et du Bosphore.\nJour 4 : Temps libre et préparation du transfert.\nJour 5 : Départ pour Antalya et installation.\nJour 6 : Découverte de la vieille ville de Kaleiçi.\nJour 7 : Visite des cascades de Düden.\nJour 8 : Journée libre au bord de la mer.\nJour 9 : Excursion et découverte des environs.\nJour 10 : Départ.",
                'included_services' => 'Hébergement dans les deux villes, petits-déjeuners et transferts prévus au programme.',
                'excluded_services' => 'Billets d’avion, repas non mentionnés, dépenses personnelles et activités optionnelles.',
                'accommodation' => 'Hôtels touristiques à Istanbul et Antalya.',
                'transport' => 'Transferts entre les villes et déplacements prévus au programme.',
                'image' => 'public/images/turquie/Antalya.jpg',
            ],
            [
                'destination' => 'turquie',
                'title' => 'À la découverte de la Cappadoce',
                'description' => 'Un séjour consacré aux paysages volcaniques, aux vallées et aux villages traditionnels de Cappadoce.',
                'duration_days' => 6,
                'price_per_person' => 5200,
                'departure_date' => '2027-05-12',
                'return_date' => '2027-05-17',
                'capacity' => 15,
                'program' => "Jour 1 : Arrivée et installation.\nJour 2 : Découverte de Göreme et de son musée en plein air.\nJour 3 : Exploration des vallées de Cappadoce.\nJour 4 : Visite d’une ville souterraine.\nJour 5 : Découverte des villages et temps libre.\nJour 6 : Départ.",
                'included_services' => 'Hébergement, petits-déjeuners et excursions indiquées au programme.',
                'excluded_services' => 'Vol en montgolfière, billets d’avion, repas non mentionnés et dépenses personnelles.',
                'accommodation' => 'Hébergement touristique traditionnel en Cappadoce.',
                'transport' => 'Transferts et déplacements prévus pendant les excursions.',
                'image' => 'public/images/turquie/Cappadocia.jpg',
            ],

            // FRANCE
            [
                'destination' => 'france',
                'title' => 'Escapade à Paris',
                'description' => 'Découvrez les monuments emblématiques, les quartiers célèbres et les musées de Paris.',
                'duration_days' => 6,
                'price_per_person' => 6200,
                'departure_date' => '2027-03-20',
                'return_date' => '2027-03-25',
                'capacity' => 20,
                'program' => "Jour 1 : Arrivée et installation à l’hôtel.\nJour 2 : Découverte de la tour Eiffel et du Trocadéro.\nJour 3 : Visite du musée du Louvre.\nJour 4 : Promenade sur les Champs-Élysées et découverte de l’Arc de Triomphe.\nJour 5 : Visite de Montmartre et temps libre.\nJour 6 : Départ.",
                'included_services' => 'Hébergement, petits-déjeuners et visites prévues au programme.',
                'excluded_services' => 'Billets d’avion, repas non mentionnés, entrées optionnelles et dépenses personnelles.',
                'accommodation' => 'Hôtel touristique à Paris.',
                'transport' => 'Transferts prévus et déplacements touristiques.',
                'image' => 'public/images/france/paris.jpg',
            ],
            [
                'destination' => 'france',
                'title' => 'Paris et la Côte d’Azur',
                'description' => 'Un circuit entre la capitale française et les paysages méditerranéens de Nice et de ses environs.',
                'duration_days' => 9,
                'price_per_person' => 8900,
                'departure_date' => '2027-04-15',
                'return_date' => '2027-04-23',
                'capacity' => 16,
                'program' => "Jour 1 : Arrivée à Paris.\nJour 2 : Découverte des monuments parisiens.\nJour 3 : Visite culturelle et temps libre.\nJour 4 : Transfert vers Nice.\nJour 5 : Découverte de la vieille ville de Nice.\nJour 6 : Promenade sur la Promenade des Anglais.\nJour 7 : Excursion à Monaco.\nJour 8 : Journée libre sur la Côte d’Azur.\nJour 9 : Départ.",
                'included_services' => 'Hébergement, petits-déjeuners et transferts prévus au programme.',
                'excluded_services' => 'Billets d’avion, repas non mentionnés, visites optionnelles et dépenses personnelles.',
                'accommodation' => 'Hôtels touristiques à Paris et à Nice.',
                'transport' => 'Transferts entre les villes et déplacements prévus au programme.',
                'image' => 'public/images/france/nice.jpg',
            ],
            [
                'destination' => 'france',
                'title' => 'Découverte de Lyon et Annecy',
                'description' => 'Explorez le patrimoine de Lyon puis profitez des paysages et du lac d’Annecy.',
                'duration_days' => 5,
                'price_per_person' => 4800,
                'departure_date' => '2027-05-05',
                'return_date' => '2027-05-09',
                'capacity' => 18,
                'program' => "Jour 1 : Arrivée à Lyon et installation.\nJour 2 : Découverte du Vieux Lyon et de ses ruelles.\nJour 3 : Transfert vers Annecy et promenade dans la vieille ville.\nJour 4 : Découverte du lac d’Annecy et temps libre.\nJour 5 : Départ.",
                'included_services' => 'Hébergement, petits-déjeuners et transferts prévus au programme.',
                'excluded_services' => 'Billets d’avion, repas non mentionnés et dépenses personnelles.',
                'accommodation' => 'Hôtels touristiques à Lyon et Annecy.',
                'transport' => 'Transferts entre les villes et déplacements prévus au programme.',
                'image' => 'public/images/france/lyon.jpg',
            ],
            

            // SUISSE
            [
                'destination' => 'suisse',
                'title' => 'Les incontournables de la Suisse',
                'description' => 'Découvrez Genève, Lausanne et les paysages des lacs suisses.',
                'duration_days' => 7,
                'price_per_person' => 8500,
                'departure_date' => '2027-06-01',
                'return_date' => '2027-06-07',
                'capacity' => 16,
                'program' => "Jour 1 : Arrivée à Genève.\nJour 2 : Découverte du centre-ville et du lac Léman.\nJour 3 : Excursion à Lausanne.\nJour 4 : Découverte de Montreux.\nJour 5 : Promenade et découverte des paysages alpins.\nJour 6 : Temps libre et activités au choix.\nJour 7 : Départ.",
                'included_services' => 'Hébergement, petits-déjeuners et visites prévues au programme.',
                'excluded_services' => 'Billets d’avion, repas non mentionnés, activités optionnelles et dépenses personnelles.',
                'accommodation' => 'Hôtels touristiques dans les villes visitées.',
                'transport' => 'Transferts et déplacements prévus au programme.',
                'image' => 'public/images/Suisse/geneve.jpg',
            ],
            [
                'destination' => 'suisse',
                'title' => 'Montagnes et villages alpins',
                'description' => 'Un circuit à travers les paysages alpins et les villages traditionnels suisses.',
                'duration_days' => 6,
                'price_per_person' => 9200,
                'departure_date' => '2027-07-10',
                'return_date' => '2027-07-15',
                'capacity' => 14,
                'program' => "Jour 1 : Arrivée et installation à Interlaken.\nJour 2 : Découverte d’Interlaken et de ses environs.\nJour 3 : Excursion dans la région de Lauterbrunnen.\nJour 4 : Découverte de Grindelwald.\nJour 5 : Promenade et temps libre en montagne.\nJour 6 : Départ.",
                'included_services' => 'Hébergement, petits-déjeuners et excursions prévues au programme.',
                'excluded_services' => 'Billets d’avion, remontées mécaniques non prévues, repas et dépenses personnelles.',
                'accommodation' => 'Hôtels touristiques dans la région alpine.',
                'transport' => 'Transferts et déplacements prévus pour les excursions.',
                'image' => 'public/images/Suisse/Montreux.jpg',
            ],
            [
                'destination' => 'suisse',
                'title' => 'Genève, Zurich et Lucerne',
                'description' => 'Un voyage pour découvrir trois villes suisses et leurs principaux sites touristiques.',
                'duration_days' => 8,
                'price_per_person' => 9900,
                'departure_date' => '2027-08-05',
                'return_date' => '2027-08-12',
                'capacity' => 16,
                'program' => "Jour 1 : Arrivée à Genève.\nJour 2 : Découverte de Genève.\nJour 3 : Transfert vers Lucerne.\nJour 4 : Découverte du centre historique de Lucerne.\nJour 5 : Promenade au bord du lac.\nJour 6 : Départ pour Zurich.\nJour 7 : Découverte de Zurich et temps libre.\nJour 8 : Départ.",
                'included_services' => 'Hébergement, petits-déjeuners et transferts prévus au programme.',
                'excluded_services' => 'Billets d’avion, repas non mentionnés et dépenses personnelles.',
                'accommodation' => 'Hôtels touristiques à Genève, Lucerne et Zurich.',
                'transport' => 'Transferts entre les villes et déplacements prévus au programme.',
                'image' => 'public/images/Suisse/Lucerne.jpg',
            ],

            // CHINE
            [
                'destination' => 'chine',
                'title' => 'Les trésors de Pékin',
                'description' => 'Découvrez les monuments impériaux, les quartiers traditionnels et la Grande Muraille.',
                'duration_days' => 7,
                'price_per_person' => 10500,
                'departure_date' => '2027-04-10',
                'return_date' => '2027-04-16',
                'capacity' => 16,
                'program' => "Jour 1 : Arrivée à Pékin et installation.\nJour 2 : Découverte de la place Tian’anmen et de la Cité interdite.\nJour 3 : Visite du Temple du Ciel.\nJour 4 : Excursion à la Grande Muraille.\nJour 5 : Découverte des hutongs traditionnels.\nJour 6 : Temps libre et découverte de la ville.\nJour 7 : Départ.",
                'included_services' => 'Hébergement, petits-déjeuners et visites indiquées au programme.',
                'excluded_services' => 'Billets d’avion, visa si nécessaire, repas non mentionnés et dépenses personnelles.',
                'accommodation' => 'Hôtel touristique à Pékin.',
                'transport' => 'Transferts et déplacements prévus pendant les visites.',
                'image' => 'public/images/chine/Beijing.jpg',
            ],
            [
                'destination' => 'chine',
                'title' => 'Pékin et Shanghai',
                'description' => 'Un circuit entre les monuments historiques de Pékin et le paysage urbain moderne de Shanghai.',
                'duration_days' => 9,
                'price_per_person' => 13800,
                'departure_date' => '2027-05-15',
                'return_date' => '2027-05-23',
                'capacity' => 14,
                'program' => "Jour 1 : Arrivée à Pékin.\nJour 2 : Découverte de la Cité interdite.\nJour 3 : Excursion à la Grande Muraille.\nJour 4 : Temps libre et transfert vers Shanghai.\nJour 5 : Découverte du Bund.\nJour 6 : Visite du jardin Yu et de la vieille ville.\nJour 7 : Découverte des quartiers modernes.\nJour 8 : Temps libre.\nJour 9 : Départ.",
                'included_services' => 'Hébergement, petits-déjeuners et transferts prévus au programme.',
                'excluded_services' => 'Billets d’avion, visa si nécessaire, repas non mentionnés et dépenses personnelles.',
                'accommodation' => 'Hôtels touristiques à Pékin et Shanghai.',
                'transport' => 'Transferts entre les villes et déplacements prévus au programme.',
                'image' => 'public/images/chine/Shanghai.jpg',
            ],
            [
                'destination' => 'chine',
                'title' => 'Paysages et culture de Guilin',
                'description' => 'Explorez les paysages karstiques, les rivières et les villages de la région de Guilin.',
                'duration_days' => 6,
                'price_per_person' => 9800,
                'departure_date' => '2027-06-15',
                'return_date' => '2027-06-20',
                'capacity' => 12,
                'program' => "Jour 1 : Arrivée à Guilin.\nJour 2 : Découverte de la ville et des paysages environnants.\nJour 3 : Croisière touristique sur la rivière Li, selon les conditions locales.\nJour 4 : Découverte de Yangshuo.\nJour 5 : Promenade dans la campagne et temps libre.\nJour 6 : Départ.",
                'included_services' => 'Hébergement, petits-déjeuners et excursions prévues au programme.',
                'excluded_services' => 'Billets d’avion, visa si nécessaire, repas non mentionnés et dépenses personnelles.',
                'accommodation' => 'Hôtels touristiques à Guilin et dans ses environs.',
                'transport' => 'Transferts et déplacements prévus au programme.',
                'image' => 'public/images/chine/xian.jpg',
            ],
        ];



        $hotelDetails = [
    // 1. Découverte d’Istanbul
    [
        'hotel_name' => 'Radisson Hotel Istanbul Sultanahmet',
        'hotel_description' => 'Exemple d’hébergement pour l’étape à Istanbul. Situé dans le quartier historique de Sultanahmet, près de Sainte-Sophie, de la Mosquée Bleue et du palais de Topkapi. Hébergement proposé à titre indicatif, sous réserve de disponibilité.',
        'hotel_image' => 'public/images/hotels/Shangri-La Guilin.webp',
    ],

    // 2. Istanbul et Antalya
    [
        'hotel_name' => 'Puding Hotel Antalya',
        'hotel_description' => 'Exemple d’hébergement pour l’étape à Antalya. Cet hôtel boutique se trouve dans le quartier historique de Kaleiçi, dans un ensemble de demeures restaurées. L’hébergement à Istanbul reste à confirmer.',
        'hotel_image' => 'public/images/hotels/Shangri-La Guilin.webp',
    ],

    // 3. Cappadoce
    [
        'hotel_name' => 'Aydınlı Cave Hotel',
        'hotel_description' => 'Exemple d’hébergement à Göreme, au cœur de la Cappadoce. Cet hôtel familial aménagé dans la roche se trouve près du centre du village et offre une vue sur le parc national de Göreme. Sous réserve de disponibilité.',
        'hotel_image' => 'public/images/hotels/Shangri-La Guilin.webp',
    ],

    // 4. Escapade à Paris
    [
        'hotel_name' => 'Pullman Paris Tour Eiffel',
        'hotel_description' => 'Hôtel situé au pied de la tour Eiffel et à proximité du Trocadéro. Certaines chambres offrent une vue sur la tour Eiffel ou les jardins. Hébergement proposé à titre indicatif, sous réserve de disponibilité.',
        'hotel_image' => 'public/images/hotels/Shangri-La Guilin.webp',
    ],

    // 5. Paris et la Côte d’Azur
    [
        'hotel_name' => 'AC Hotel Nice',
        'hotel_description' => 'Exemple d’hébergement pour l’étape à Nice, sur la Promenade des Anglais. L’établissement dispose notamment d’une piscine extérieure sur le toit, ouverte en saison. L’hébergement de l’étape parisienne reste à confirmer.',
        'hotel_image' => 'public/images/hotels/Shangri-La Guilin.webp',
    ],

    // 6. Lyon et Annecy
    [
        'hotel_name' => 'Le Royal Lyon - MGallery',
        'hotel_description' => 'Hôtel situé place Bellecour, au centre de Lyon et à proximité des sites historiques. Exemple d’hébergement pour l’étape lyonnaise ; l’hébergement à Annecy reste à confirmer.',
        'hotel_image' => 'public/images/hotels/Shangri-La Guilin.webp',
    ],

    // 7. Incontournables de la Suisse
    [
        'hotel_name' => 'HOTEL.D Geneva',
        'hotel_description' => 'Hôtel design situé dans le centre de Genève, à quelques minutes du lac Léman et de la gare Cornavin. Exemple d’hébergement pour l’étape genevoise, sous réserve de disponibilité.',
        'hotel_image' => 'public/images/hotels/Shangri-La Guilin.webp',
    ],

    // 8. Montagnes et villages alpins
    [
        'hotel_name' => 'Hotel Interlaken',
        'hotel_description' => 'Hôtel situé dans le quartier historique d’Interlaken, avec un style traditionnel et un accès pratique aux excursions dans les Alpes. Hébergement proposé à titre indicatif, sous réserve de disponibilité.',
        'hotel_image' => 'public/images/hotels/Shangri-La Guilin.webp',
    ],

    // 9. Genève, Zurich et Lucerne
    [
        'hotel_name' => 'Hotel Schweizerhof Luzern',
        'hotel_description' => 'Hôtel au bord du lac des Quatre-Cantons, près de la vieille ville de Lucerne. Exemple d’hébergement pour l’étape à Lucerne ; les hébergements à Genève et Zurich restent à confirmer.',
        'hotel_image' => 'public/images/hotels/Shangri-La Guilin.webp',
    ],

    // 10. Trésors de Pékin
    [
        'hotel_name' => 'Grand Hyatt Beijing',
        'hotel_description' => 'Hôtel situé dans le quartier de Wangfujing, à proximité de la place Tian’anmen et de la Cité interdite. Hébergement proposé à titre indicatif, sous réserve de disponibilité.',
        'hotel_image' => 'public/images/hotels/Shangri-La Guilin.webp',
    ],

    // 11. Pékin et Shanghai
    [
        'hotel_name' => 'Pudong Shangri-La, Shanghai',
        'hotel_description' => 'Hôtel situé dans le quartier de Lujiazui, avec vue sur le Bund et le fleuve Huangpu. Exemple d’hébergement pour l’étape à Shanghai ; l’hébergement à Pékin reste à confirmer.',
        'hotel_image' => 'public/images/hotels/Shangri-La Guilin.webp',
    ],

    // 12. Guilin
    [
        'hotel_name' => 'Shangri-La Guilin',
        
        'hotel_description' => 'Hôtel situé sur les rives de la rivière Li, avec des jardins paysagers et des vues sur les reliefs karstiques de Guilin. Hébergement proposé à titre indicatif, sous réserve de disponibilité.',
        'hotel_image' => 'public/images/hotels/Shangri-La Guilin.webp',
    ],
];

    foreach ($trips as $index => $tripData) {
    $tripData = array_merge($tripData, $hotelDetails[$index]);

    $destination = $destinationModels[$tripData['destination']];

    unset($tripData['destination']);

    $tripData['destination_id'] = $destination->id;
    $tripData['status'] = 'published';

    Trip::updateOrCreate(
        [
            'destination_id' => $destination->id,
            'title' => $tripData['title'],
        ],
        $tripData
    );
}
    }
}
