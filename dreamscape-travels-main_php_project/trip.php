<?php
$tripId = isset($_GET['id']) ? (int)$_GET['id'] : 1;

$tripData = [
  1 => [
    'title'           => 'Goa Beach Retreat & Historic Churches',
    'subtitle'        => 'India · 5 Days, 4 Nights',
    'desc'            => 'Experience the vibrant atmosphere of Goa, combining pristine beaches with rich Portuguese heritage. Enjoy water sports, vibrant nightlife, and historic architecture that tells the story of centuries of cultural fusion.',
    'region'          => 'Asia',
    'country'         => 'India',
    'destination'     => 'Goa',
    'tags'            => ['Beach', 'Heritage', 'Nightlife', 'Solo Traveler', 'Group Tours'],
    'highlights'      => ['Baga & Calangute Beach', 'Basilica of Bom Jesus', 'Fort Aguada', 'Dudhsagar Falls'],
    'itinerary_intro' => 'Enjoy a sun-soaked getaway through Goa\'s most iconic shores and landmarks. You\'ll have ample free time at each stop to soak in the atmosphere. Start with a relaxed beach arrival, explore the northern beaches and water sports, then step back in time through Old Goa\'s UNESCO-listed churches before a final day of leisure.',
    'original_price'  => 55000,
    'sale_price'      => 38500,
    'is_flash_sale'   => true,
    'images'          => [
      'https://images.unsplash.com/photo-1512343879784-a960bf40e7f2?q=80&w=1200',
      'https://images.unsplash.com/photo-1587922546307-776227941871?q=80&w=400',
      'https://images.unsplash.com/photo-1605826832916-d0ea5d6e71f4?q=80&w=400',
    ],
    'itinerary' => [
      [
        'day'   => '1st Day',
        'title' => 'Arrival in Goa',
        'desc'  => 'Arrive at Dabolim Airport and transfer to your beachfront resort in North Goa. The evening is free to relax on the sandy shores and watch the sunset over the Arabian Sea.',
        'image' => '',
      ],
      [
        'day'   => '2nd Day',
        'title' => 'North Goa Beaches',
        'desc'  => 'Explore the famous beaches of North Goa — Baga, Calangute, and Anjuna. Try thrilling water sports like parasailing and jet-skiing, or simply relax under a palm tree.',
        'image' => 'https://images.unsplash.com/photo-1587922546307-776227941871?q=80&w=600',
      ],
      [
        'day'   => '3rd Day',
        'title' => 'Old Goa Heritage Tour',
        'desc'  => 'Discover the magnificent churches of Old Goa, a UNESCO World Heritage site. Visit the Basilica of Bom Jesus, Se Cathedral, and the Church of St. Francis of Assisi.',
        'image' => 'https://images.unsplash.com/photo-1605826832916-d0ea5d6e71f4?q=80&w=600',
      ],
      [
        'day'   => '4th Day',
        'title' => 'South Goa & Dudhsagar Falls',
        'desc'  => 'Head south to the serene beaches of Colva and Benaulim, then journey to the spectacular four-tiered Dudhsagar Falls hidden deep in the jungle.',
        'image' => '',
      ],
      [
        'day'   => '5th Day',
        'title' => 'Departure',
        'desc'  => 'Enjoy a leisurely breakfast at the resort. Spend your remaining hours browsing the local flea markets for souvenirs before transferring to the airport for your return flight.',
        'image' => '',
      ],
    ],
  ],

  2 => [
    'title'           => 'Kerala Backwaters & Munnar Hills',
    'subtitle'        => 'India · 7 Days, 6 Nights',
    'desc'            => 'Travel independently through Kerala\'s most enchanting landscapes — drift along the serene Alleppey backwaters on a traditional houseboat, and explore the lush, rolling tea plantations of Munnar.',
    'region'          => 'Asia',
    'country'         => 'India',
    'destination'     => 'Kerala',
    'tags'            => ['Nature', 'Culture', 'Honeymoon', 'Solo Traveler', 'Group Tours'],
    'highlights'      => ['Munnar Tea Estates', 'Alleppey Houseboat', 'Kochi Heritage Walk', 'Local Spice Markets'],
    'itinerary_intro' => 'Enjoy a scenic self-guided adventure through Kerala\'s most iconic regions. You\'ll have enough free time to explore each one at your own pace. Start in historic Kochi, discovering the Chinese fishing nets. Then, hop on a transfer to Munnar to visit ancient tea hills. Finally, head to Alleppey for a vibrant backwater experience.',
    'original_price'  => 65000,
    'sale_price'      => 45000,
    'is_flash_sale'   => true,
    'images'          => [
      'https://images.unsplash.com/photo-1602216056096-3b40cc0c9944?q=80&w=1200',
      'https://images.unsplash.com/photo-1593693397690-362cb9666fc2?q=80&w=400',
      'https://images.unsplash.com/photo-1574052345517-f5da1fe30e8c?q=80&w=400',
    ],
    'itinerary' => [
      [
        'day'   => '1st Day',
        'title' => 'Delhi – Kochi',
        'desc'  => 'Get ready to start your adventure! Head to the airport at the indicated time to board your flight to Kochi. Overnight at hotel.',
        'image' => '',
      ],
      [
        'day'   => '2nd Day',
        'title' => 'Discover Kochi',
        'desc'  => 'Explore the historic port city. Visit the iconic Chinese Fishing Nets, Fort Kochi, and the bustling spice markets lining the waterfront.',
        'image' => 'https://images.unsplash.com/photo-1593693397690-362cb9666fc2?q=80&w=600',
      ],
      [
        'day'   => '3rd Day',
        'title' => 'Kochi – Munnar',
        'desc'  => 'Transfer to the rolling tea gardens of Munnar. Enjoy panoramic views of the Western Ghats and visit a local tea museum to learn about the craft of tea making.',
        'image' => 'https://images.unsplash.com/photo-1574052345517-f5da1fe30e8c?q=80&w=600',
      ],
      [
        'day'   => '4th Day',
        'title' => 'Alleppey Backwaters',
        'desc'  => 'Head down to Alleppey to board a traditional houseboat. Glide through serene backwaters, passing paddy fields and coconut groves, to experience authentic rural Kerala life.',
        'image' => 'https://images.unsplash.com/photo-1602216056096-3b40cc0c9944?q=80&w=600',
      ],
      [
        'day'   => '5th Day',
        'title' => 'Thekkady Wildlife',
        'desc'  => 'Visit Periyar Wildlife Sanctuary in Thekkady. Take a boat safari on Periyar Lake to spot elephants, bison, and exotic birds in their natural habitat.',
        'image' => '',
      ],
      [
        'day'   => '6th Day',
        'title' => 'Kovalam Beach',
        'desc'  => 'Relax on the golden crescent of Kovalam Beach. Explore the lighthouse beach promenade or indulge in a traditional Ayurvedic spa treatment.',
        'image' => '',
      ],
      [
        'day'   => '7th Day',
        'title' => 'Departure from Trivandrum',
        'desc'  => 'After a final Kerala breakfast, transfer to Trivandrum International Airport for your return flight. Take home memories of God\'s Own Country.',
        'image' => '',
      ],
    ],
  ],

  3 => [
    'title'           => 'Rajasthan Royal Forts & Desert Safari',
    'subtitle'        => 'India · 9 Days, 8 Nights',
    'desc'            => 'Discover the Land of Kings. From the pink hues of Jaipur to the golden sands of Jaisalmer, experience royal history, stunning forts, and the magic of a Thar Desert camel safari.',
    'region'          => 'Asia',
    'country'         => 'India',
    'destination'     => 'Rajasthan',
    'tags'            => ['Culture', 'Heritage', 'Adventure', 'Group Tours', 'Honeymoon'],
    'highlights'      => ['Amber Fort, Jaipur', 'Mehrangarh Fort, Jodhpur', 'Jaisalmer Desert Camp', 'Udaipur Lake Palace'],
    'itinerary_intro' => 'Journey through the royal heartland of India, where every city tells a different story. Explore Jaipur\'s pink bazaars, marvel at Jodhpur\'s blue city from a towering hilltop fort, lose yourself in Jaisalmer\'s golden sandstone alleys, and end with the romantic lakes of Udaipur.',
    'original_price'  => 75000,
    'sale_price'      => 52500,
    'is_flash_sale'   => true,
    'images'          => [
      'https://images.unsplash.com/photo-1477587458883-47145ed94245?q=80&w=1200',
      'https://images.unsplash.com/photo-1599661559881-28564a9388df?q=80&w=400',
      'https://images.unsplash.com/photo-1596796695276-f87c71d24546?q=80&w=400',
    ],
    'itinerary' => [
      [
        'day'   => '1st Day',
        'title' => 'Arrival in Jaipur',
        'desc'  => 'Arrive in the Pink City and check in to your heritage hotel. Spend the evening walking through the vibrant local bazaars, sampling street food and experiencing local life.',
        'image' => '',
      ],
      [
        'day'   => '2nd Day',
        'title' => 'Amber Fort & City Palace',
        'desc'  => 'Take a guided tour of the majestic Amber Fort — arrive by elephant for the full royal experience. Explore the ornate City Palace and the astronomical Jantar Mantar observatory.',
        'image' => 'https://images.unsplash.com/photo-1477587458883-47145ed94245?q=80&w=600',
      ],
      [
        'day'   => '3rd Day',
        'title' => 'Jodhpur — The Blue City',
        'desc'  => 'Travel to Jodhpur. Visit the towering Mehrangarh Fort offering stunning views of the cobalt-blue painted houses below. Explore the vibrant Sardar Market at sunset.',
        'image' => 'https://images.unsplash.com/photo-1599661559881-28564a9388df?q=80&w=600',
      ],
      [
        'day'   => '4th Day',
        'title' => 'Jaisalmer — The Golden City',
        'desc'  => 'Journey to Jaisalmer, the golden desert city rising dramatically from the Thar. Explore the living Jaisalmer Fort, whose honey-coloured sandstone walls glow at sunset.',
        'image' => 'https://images.unsplash.com/photo-1596796695276-f87c71d24546?q=80&w=600',
      ],
      [
        'day'   => '5th Day',
        'title' => 'Thar Desert Safari',
        'desc'  => 'Experience the magic of the Thar Desert on a camel safari to the Sam Sand Dunes. Spend the night at a luxury desert camp under a canopy of stars with folk music and dance.',
        'image' => '',
      ],
      [
        'day'   => '6th Day',
        'title' => 'Bikaner Camel Fair',
        'desc'  => 'Visit the ancient walled city of Bikaner, home to the stunning Junagarh Fort. Explore the famous camel research station and browse local handicraft markets.',
        'image' => '',
      ],
      [
        'day'   => '7th Day',
        'title' => 'Udaipur — City of Lakes',
        'desc'  => 'Arrive in romantic Udaipur. Take a boat ride on Lake Pichola to the iconic Lake Palace and enjoy views of the City Palace reflected in the shimmering waters.',
        'image' => '',
      ],
      [
        'day'   => '8th Day',
        'title' => 'Udaipur Sightseeing',
        'desc'  => 'Explore the City Palace, Jagdish Temple, and the colourful Saheliyon-ki-Bari gardens. Enjoy a candlelit dinner by the lakeside.',
        'image' => '',
      ],
      [
        'day'   => '9th Day',
        'title' => 'Departure',
        'desc'  => 'Enjoy a final Rajasthani breakfast before transferring to Udaipur Airport for your return flight. Carry home the memories of the Land of Kings.',
        'image' => '',
      ],
    ],
  ],

  4 => [
    'title'           => 'Ladakh Monasteries & Pangong Lake',
    'subtitle'        => 'India · 8 Days, 7 Nights',
    'desc'            => 'Explore the surreal high-altitude landscapes of Ladakh — ancient Buddhist monasteries perched on cliffsides, the shimmering blue of Pangong Tso, and the stark, breathtaking beauty of the Himalayas.',
    'region'          => 'Asia',
    'country'         => 'India',
    'destination'     => 'Ladakh',
    'tags'            => ['Adventure', 'Nature', 'Culture', 'Solo Traveler', 'Photography'],
    'highlights'      => ['Pangong Tso Lake', 'Thiksey Monastery', 'Nubra Valley & Sand Dunes', 'Magnetic Hill, Leh'],
    'itinerary_intro' => 'Venture into one of the world\'s last great wildernesses. Acclimatise in the ancient capital of Leh, explore cliff-hugging Buddhist monasteries, ride across high mountain passes, and camp on the shores of the impossibly blue Pangong Lake. This is adventure travel at its most awe-inspiring.',
    'original_price'  => 85000,
    'sale_price'      => 59500,
    'is_flash_sale'   => false,
    'images'          => [
      'https://images.pexels.com/photos/15879225/pexels-photo-15879225.jpeg?auto=compress&cs=tinysrgb&w=1200',
      'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?q=80&w=400',
      'https://images.unsplash.com/photo-1542401886-65d6c61db217?q=80&w=400',
    ],
    'itinerary' => [
      [
        'day'   => '1st Day',
        'title' => 'Arrival in Leh (3500m)',
        'desc'  => 'Fly into Leh Kushok Bakula Rimpochee Airport with stunning Himalayan views on approach. Rest the entire day for acclimatisation to the high altitude. Light walk around the local market in the evening.',
        'image' => '',
      ],
      [
        'day'   => '2nd Day',
        'title' => 'Leh Local Sightseeing',
        'desc'  => 'Visit the 9-story Leh Palace offering panoramic views of the city. Explore Shanti Stupa and the colourful main bazaar. Visit Spituk Monastery in the afternoon.',
        'image' => 'https://images.pexels.com/photos/15879225/pexels-photo-15879225.jpeg?auto=compress&cs=tinysrgb&w=600',
      ],
      [
        'day'   => '3rd Day',
        'title' => 'Thiksey & Hemis Monastery',
        'desc'  => 'Drive to the magnificent Thiksey Monastery, resembling the Potala Palace of Lhasa. Continue to Hemis — Ladakh\'s largest and richest monastery, famous for its grand festival.',
        'image' => '',
      ],
      [
        'day'   => '4th Day',
        'title' => 'Nubra Valley via Khardung La',
        'desc'  => 'Cross the world\'s highest motorable road, Khardung La Pass (5359m), descending into the lush Nubra Valley. Enjoy a double-humped Bactrian camel ride on the sand dunes of Hunder.',
        'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?q=80&w=600',
      ],
      [
        'day'   => '5th Day',
        'title' => 'Pangong Tso Lake',
        'desc'  => 'Drive to the legendary Pangong Lake (4350m) stretching 134km into Tibet. The shimmering blue waters change colour through the day. Camp overnight on the lakeside.',
        'image' => 'https://images.unsplash.com/photo-1542401886-65d6c61db217?q=80&w=600',
      ],
      [
        'day'   => '6th Day',
        'title' => 'Return to Leh via Chang La',
        'desc'  => 'Watch sunrise over Pangong Lake — a bucket-list moment. Return to Leh via Chang La Pass (5360m), the third-highest motorable road in the world.',
        'image' => '',
      ],
      [
        'day'   => '7th Day',
        'title' => 'Magnetic Hill & Gurudwara Pathar Sahib',
        'desc'  => 'Visit the mysterious Magnetic Hill where vehicles appear to roll uphill. Pay respects at the 16th-century Gurudwara Pathar Sahib and see the Hall of Fame war memorial.',
        'image' => '',
      ],
      [
        'day'   => '8th Day',
        'title' => 'Departure from Leh',
        'desc'  => 'Early morning transfer to Leh Airport for your return flight. Carry home the silence of the mountains and the colour of the prayer flags.',
        'image' => '',
      ],
    ],
  ],

  5 => [
    'title'           => 'Himachal Snow Peaks & Valley Tour',
    'subtitle'        => 'India · 10 Days, 9 Nights',
    'desc'            => 'From the apple orchards of Shimla to the snow-blanketed valleys of Spiti, this Himachal Pradesh tour takes you through colonial hill stations, ancient monasteries, and some of the most dramatic mountain scenery in the world.',
    'region'          => 'Asia',
    'country'         => 'India',
    'destination'     => 'Himachal Pradesh',
    'tags'            => ['Adventure', 'Nature', 'Culture', 'Skiing', 'Group Tours'],
    'highlights'      => ['Rohtang Pass & Snow Point', 'Spiti Valley Monasteries', 'Shimla Ridge & Mall Road', 'Solang Valley Adventure'],
    'itinerary_intro' => 'Traverse the diverse landscapes of Himachal Pradesh, from the charming British-era hill station of Shimla to the stark, spiritual valleys of Spiti. Trek through alpine meadows, cross high mountain passes still blanketed in snow, and discover centuries-old Buddhist culture nestled among the world\'s highest peaks.',
    'original_price'  => 82000,
    'sale_price'      => 59500,
    'is_flash_sale'   => false,
    'images'          => [
      'https://images.unsplash.com/photo-1626621341517-bbf3d9990a23?q=80&w=1200',
      'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?q=80&w=400',
      'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?q=80&w=400',
    ],
    'itinerary' => [
      [
        'day'   => '1st Day',
        'title' => 'Arrival in Shimla',
        'desc'  => 'Arrive in Shimla, the former summer capital of British India. Check in and stroll along the famous Mall Road and Ridge with panoramic views of the Himalayan ranges.',
        'image' => '',
      ],
      [
        'day'   => '2nd Day',
        'title' => 'Shimla Sightseeing',
        'desc'  => 'Explore the Viceregal Lodge (now Rashtrapati Niwas), Christ Church, Jakhu Temple, and the colourful local handicraft markets of Shimla.',
        'image' => 'https://images.unsplash.com/photo-1626621341517-bbf3d9990a23?q=80&w=600',
      ],
      [
        'day'   => '3rd Day',
        'title' => 'Shimla to Manali',
        'desc'  => 'Scenic drive from Shimla to Manali through the Kullu Valley, passing through fruit orchards, pine forests, and the roaring Beas River.',
        'image' => '',
      ],
      [
        'day'   => '4th Day',
        'title' => 'Solang Valley & Snow Point',
        'desc'  => 'Visit Solang Valley, a hub of adventure activities — skiing, zorbing, and paragliding. Drive to the nearest snow point for snowfall and snowball fights.',
        'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?q=80&w=600',
      ],
      [
        'day'   => '5th Day',
        'title' => 'Rohtang Pass (3978m)',
        'desc'  => 'Cross the legendary Rohtang Pass, gateway to the Lahaul & Spiti district. Witness spectacular views of glaciers, snow-capped peaks, and the dramatic change in landscape.',
        'image' => '',
      ],
      [
        'day'   => '6th Day',
        'title' => 'Kaza — Heart of Spiti',
        'desc'  => 'Continue into the remote Spiti Valley to the district headquarters of Kaza. Acclimatise and explore the bustling little market town against a dramatic mountain backdrop.',
        'image' => '',
      ],
      [
        'day'   => '7th Day',
        'title' => 'Key Monastery & Kibber Village',
        'desc'  => 'Visit Key Gompa, a thousand-year-old monastery perched dramatically on a hilltop at 4166m. Continue to Kibber, one of the world\'s highest inhabited villages.',
        'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?q=80&w=600',
      ],
      [
        'day'   => '8th Day',
        'title' => 'Chandratal — Moon Lake',
        'desc'  => 'Trek to the stunning crescent-shaped Chandratal Lake (4300m) — the "Moon Lake" — whose turquoise waters shimmer in the thin mountain air.',
        'image' => '',
      ],
      [
        'day'   => '9th Day',
        'title' => 'Return to Manali',
        'desc'  => 'Scenic return drive to Manali via the Atal Tunnel, a 9km engineering marvel that provides year-round access to the Rohtang Pass.',
        'image' => '',
      ],
      [
        'day'   => '10th Day',
        'title' => 'Departure',
        'desc'  => 'Transfer to Bhuntar Airport (Kullu-Manali Airport) for your return flight, or board the overnight Volvo bus back to Delhi. The mountains bid you farewell.',
        'image' => '',
      ],
    ],
  ],

  6 => [
    'title'           => 'Golden Triangle: Delhi, Agra & Jaipur',
    'subtitle'        => 'India · 8 Days, 7 Nights',
    'desc'            => 'India\'s most iconic circuit — the Golden Triangle — connects the imperial grandeur of Delhi, the undying romance of the Taj Mahal in Agra, and the pink-hued royalty of Jaipur in one unforgettable journey.',
    'region'          => 'Asia',
    'country'         => 'India',
    'destination'     => 'Delhi · Agra · Jaipur',
    'tags'            => ['Heritage', 'Culture', 'Honeymoon', 'Group Tours', 'Photography'],
    'highlights'      => ['Taj Mahal at Sunrise', 'Red Fort, Delhi', 'Amber Fort, Jaipur', 'Agra Fort & Fatehpur Sikri'],
    'itinerary_intro' => 'Follow the timeless Golden Triangle route connecting three of India\'s most magnificent cities. Stand humbled before the Taj Mahal at sunrise, explore the labyrinthine lanes of Old Delhi, climb Jaipur\'s hilltop forts, and discover the street food, bazaars, and colourful culture that make this India\'s most visited travel circuit.',
    'original_price'  => 68000,
    'sale_price'      => 45000,
    'is_flash_sale'   => true,
    'images'          => [
      'https://images.pexels.com/photos/1603650/pexels-photo-1603650.jpeg?auto=compress&cs=tinysrgb&w=1200',
      'https://images.unsplash.com/photo-1587135991058-8816b028691f?q=80&w=400',
      'https://images.unsplash.com/photo-1477587458883-47145ed94245?q=80&w=400',
    ],
    'itinerary' => [
      [
        'day'   => '1st Day',
        'title' => 'Arrival in Delhi',
        'desc'  => 'Arrive at Indira Gandhi International Airport. Transfer to your hotel in the heart of Delhi. Evening stroll at India Gate and Rajpath.',
        'image' => '',
      ],
      [
        'day'   => '2nd Day',
        'title' => 'Old & New Delhi',
        'desc'  => 'Explore the contrasts of Delhi — ride a cycle rickshaw through the spice markets of Chandni Chowk, visit Jama Masjid, Red Fort, and Humayun\'s Tomb. Explore Connaught Place in the evening.',
        'image' => 'https://images.unsplash.com/photo-1587135991058-8816b028691f?q=80&w=600',
      ],
      [
        'day'   => '3rd Day',
        'title' => 'Delhi – Agra (Taj Mahal City)',
        'desc'  => 'Travel to Agra by express train or road. Check in and freshen up before your first glimpse of the Taj Mahal at sunset — one of the world\'s most magical sights.',
        'image' => '',
      ],
      [
        'day'   => '4th Day',
        'title' => 'Taj Mahal at Sunrise',
        'desc'  => 'Rise early for the iconic Taj Mahal at sunrise experience — the white marble gleams gold in the dawn light. Then explore Agra Fort, a UNESCO World Heritage site of red sandstone and marble.',
        'image' => 'https://images.pexels.com/photos/1603650/pexels-photo-1603650.jpeg?auto=compress&cs=tinysrgb&w=600',
      ],
      [
        'day'   => '5th Day',
        'title' => 'Fatehpur Sikri & Drive to Jaipur',
        'desc'  => 'Visit the abandoned Mughal ghost city of Fatehpur Sikri en route to Jaipur — a perfectly preserved 16th-century capital frozen in time. Arrive in the Pink City for the evening.',
        'image' => '',
      ],
      [
        'day'   => '6th Day',
        'title' => 'Jaipur — Pink City',
        'desc'  => 'Discover Jaipur\'s royal heritage at the City Palace and the Jantar Mantar observatory. Shop for gems and textiles at the bustling Johari Bazaar and Bapu Market.',
        'image' => 'https://images.unsplash.com/photo-1477587458883-47145ed94245?q=80&w=600',
      ],
      [
        'day'   => '7th Day',
        'title' => 'Amber Fort & Hawa Mahal',
        'desc'  => 'Visit the spectacular Amber Fort via elephant ride, then photograph the iconic five-storey Hawa Mahal (Palace of Winds). Free afternoon to explore local craft workshops.',
        'image' => '',
      ],
      [
        'day'   => '8th Day',
        'title' => 'Jaipur – Delhi – Departure',
        'desc'  => 'Return to Delhi by express train. Transfer to the international airport for your departure flight, carrying memories of India\'s golden heartland.',
        'image' => '',
      ],
    ],
  ],
];

// Fall back to trip 1 if the requested ID doesn't exist
$currentTrip = isset($tripData[$tripId]) ? $tripData[$tripId] : $tripData[1];

// Build "More Trips" list — show 2 trips that are NOT the current one
$relatedTrips = [];
foreach ($tripData as $id => $trip) {
    if ($id !== $tripId) {
        $relatedTrips[$id] = $trip;
    }
    if (count($relatedTrips) === 2) break;
}

// Sidebar discount calculation
$discount = round((($currentTrip['original_price'] - $currentTrip['sale_price']) / $currentTrip['original_price']) * 100);
$emi      = number_format(round($currentTrip['sale_price'] / 12));

$pageTitle = $currentTrip['title'] . ' - Dreamscape Travels';
include 'includes/header.php';
?>

<main class="pt-[100px] bg-white text-foreground">
  <div class="container mx-auto px-4 lg:px-8 py-6">

    <div class="flex flex-col lg:flex-row gap-8 lg:gap-12 relative">

      <!-- ======================================================
           LEFT CONTENT COLUMN
      ====================================================== -->
      <div class="w-full lg:w-2/3">

        <!-- Hero Image Grid -->
        <div class="flex gap-4 mb-8">
          <div class="w-2/3 rounded-2xl overflow-hidden relative h-[360px]">
            <img src="<?php echo htmlspecialchars($currentTrip['images'][0]); ?>" class="w-full h-full object-cover" alt="<?php echo htmlspecialchars($currentTrip['title']); ?>">
            <div class="absolute bottom-0 inset-x-0 bg-[#f8d03f] text-black text-center py-2 text-sm font-bold opacity-90 backdrop-blur-sm">
              Free cancellation: peace of mind for just ₹4,999 per person
            </div>
          </div>
          <div class="w-1/3 flex flex-col gap-4">
            <div class="h-[172px] rounded-2xl overflow-hidden">
              <img src="<?php echo htmlspecialchars($currentTrip['images'][1]); ?>" class="w-full h-full object-cover" alt="<?php echo htmlspecialchars($currentTrip['destination']); ?>">
            </div>
            <div class="h-[172px] rounded-2xl overflow-hidden relative">
              <img src="<?php echo htmlspecialchars($currentTrip['images'][2]); ?>" class="w-full h-full object-cover" alt="<?php echo htmlspecialchars($currentTrip['destination']); ?>">
              <button class="absolute bottom-3 right-3 bg-white hover:bg-gray-100 text-black px-4 py-2 rounded-full text-sm font-semibold shadow-lg flex items-center gap-2 transition-colors">
                <i data-lucide="image" class="w-4 h-4"></i> View photos
              </button>
            </div>
          </div>
        </div>

        <!-- Breadcrumbs -->
        <div class="text-xs text-muted-foreground font-semibold tracking-widest uppercase mb-4 flex items-center gap-2">
          <span><?php echo htmlspecialchars($currentTrip['region']); ?></span>
          <span class="text-gray-300">›</span>
          <span><?php echo htmlspecialchars($currentTrip['country']); ?></span>
          <span class="text-gray-300">›</span>
          <span class="text-primary"><?php echo htmlspecialchars($currentTrip['destination']); ?></span>
        </div>

        <!-- Title & Subtitle -->
        <h1 class="text-4xl lg:text-5xl font-display font-bold text-[#1a1a1a] mb-2 leading-tight">
          <?php echo htmlspecialchars($currentTrip['title']); ?>
        </h1>
        <h2 class="text-xl text-gray-600 font-body mb-6">
          <?php echo htmlspecialchars($currentTrip['subtitle']); ?>
        </h2>

        <!-- Reviews -->
        <div class="flex items-center gap-4 mb-6">
          <span class="font-bold text-lg">Excellent</span>
          <div class="flex gap-0.5">
            <?php for ($s = 0; $s < 5; $s++): ?>
            <i data-lucide="star" class="w-5 h-5 fill-[#00b67a] text-[#00b67a]"></i>
            <?php endfor; ?>
          </div>
          <a href="#" class="text-sm font-medium underline text-gray-600 hover:text-primary">See +8k reviews</a>
        </div>

        <!-- Tags (dynamic) -->
        <div class="flex flex-wrap gap-2 mb-8">
          <?php foreach ($currentTrip['tags'] as $tag): ?>
          <span class="px-3 py-1 border border-gray-300 rounded-full text-xs font-semibold text-gray-600 uppercase tracking-wide">
            <?php echo htmlspecialchars($tag); ?>
          </span>
          <?php endforeach; ?>
        </div>

        <!-- Description -->
        <p class="text-[15px] leading-relaxed text-gray-700 font-body mb-8">
          <?php echo htmlspecialchars($currentTrip['desc']); ?>
        </p>

        <!-- Travel Crafter Profile -->
        <div class="flex items-center gap-4 mb-10 pb-10 border-b border-gray-200">
          <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=150&auto=format&fit=crop" class="w-12 h-12 rounded-full object-cover" alt="Travel Crafter">
          <div>
            <p class="text-sm font-semibold text-[#1a1a1a]">Aarav</p>
            <p class="text-xs text-gray-500 font-medium">Travel crafter</p>
          </div>
        </div>

        <!-- 4-Column Info Grid (dynamic highlights) -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-16 pb-12 border-b border-gray-200">

          <div>
            <h3 class="font-bold text-[#1a1a1a] mb-4 text-[15px]">Trip Highlights</h3>
            <ul class="text-sm text-gray-600 space-y-3 font-medium">
              <?php foreach ($currentTrip['highlights'] as $highlight): ?>
              <li class="flex items-start gap-2">
                <i data-lucide="map-pin" class="w-4 h-4 mt-0.5 text-gray-400 shrink-0"></i>
                <?php echo htmlspecialchars($highlight); ?>
              </li>
              <?php endforeach; ?>
            </ul>
          </div>

          <div>
            <h3 class="font-bold text-[#1a1a1a] mb-4 text-[15px]">Included</h3>
            <ul class="text-sm text-gray-600 space-y-3 font-medium">
              <li class="flex items-start gap-2"><i data-lucide="plane"   class="w-4 h-4 mt-0.5 text-gray-400"></i> All flights</li>
              <li class="flex items-start gap-2"><i data-lucide="bed"     class="w-4 h-4 mt-0.5 text-gray-400"></i> Accommodation</li>
              <li class="flex items-start gap-2"><i data-lucide="car"     class="w-4 h-4 mt-0.5 text-gray-400"></i> Transfers</li>
              <li class="flex items-start gap-2"><i data-lucide="compass" class="w-4 h-4 mt-0.5 text-gray-400"></i> Activities</li>
            </ul>
          </div>

          <div>
            <h3 class="font-bold text-[#1a1a1a] mb-4 text-[15px]">Availability</h3>
            <ul class="text-sm text-gray-600 space-y-4 font-medium">
              <li>Departures until December 2026</li>
              <li>Available group tours</li>
              <li>Solo travelers from +₹12,000</li>
              <li>Add up to 4 extra nights</li>
            </ul>
          </div>

          <div>
            <h3 class="font-bold text-[#1a1a1a] mb-4 text-[15px]">Categories</h3>
            <ul class="text-sm text-gray-600 space-y-4 font-medium">
              <li>Charm included</li>
              <li>Superior from +₹9,500</li>
              <li><a href="#" class="underline hover:text-primary transition-colors">What's this?</a></li>
            </ul>
          </div>

        </div>

        <!-- ================================================
             ITINERARY SECTION (fully dynamic)
        ================================================ -->
        <h2 class="text-2xl font-display font-bold text-[#1a1a1a] mb-6">Itinerary</h2>
        <p class="text-[15px] leading-relaxed text-gray-700 mb-8">
          <?php echo htmlspecialchars($currentTrip['itinerary_intro']); ?>
        </p>

        <!-- Map placeholder -->
        <div class="rounded-2xl border border-gray-200 overflow-hidden mb-12 relative">
          <img src="https://images.unsplash.com/photo-1524661135-423995f22d0b?q=80&w=1200&auto=format&fit=crop" class="w-full h-[350px] object-cover opacity-80" alt="Route map">
          <div class="absolute inset-0 bg-white/40 flex items-center justify-center">
            <button class="bg-white text-black font-semibold px-8 py-3 rounded-full shadow-lg border border-gray-200 hover:bg-gray-50 transition-colors">
              See Detailed Itinerary
            </button>
          </div>
        </div>

        <!-- Day-wise Timeline -->
        <div class="relative ml-2 mb-16">
          <!-- Vertical Line connecting the dots -->
          <div class="absolute left-[7px] top-6 bottom-6 w-[1.5px] bg-gray-100"></div>

          <?php foreach ($currentTrip['itinerary'] as $index => $dayData): ?>
          <div class="relative pl-12 pb-10 last:pb-0 group">
            <!-- Timeline Dot -->
            <div class="absolute left-0 top-2.5 w-4 h-4 rounded-full border-2 border-white <?php echo $index === 0 ? 'bg-black' : 'bg-gray-300 group-hover:bg-black'; ?> transition-colors shadow-sm z-10"></div>
            
            <div class="border-b border-gray-50 pb-8 last:border-b-0">
              <div class="flex items-center gap-3 cursor-pointer">
                <h3 class="text-lg font-bold text-[#1a1a1a] transition-colors group-hover:text-primary">
                  <?php echo htmlspecialchars($dayData['day'] . ': ' . $dayData['title']); ?>
                </h3>
              </div>
              <?php if (!empty($dayData['desc'])): ?>
              <p class="text-sm text-gray-500 mt-2 mb-4 leading-relaxed font-medium">
                <?php echo htmlspecialchars($dayData['desc']); ?>
              </p>
              <?php endif; ?>
              <?php if (!empty($dayData['image'])): ?>
              <div class="mt-4 rounded-3xl overflow-hidden shadow-sm border border-gray-100">
                <img src="<?php echo htmlspecialchars($dayData['image']); ?>" class="w-full h-80 object-cover hover:scale-105 transition-transform duration-700" alt="<?php echo htmlspecialchars($dayData['title']); ?>" onerror="this.onerror=null;this.src='https://images.pexels.com/photos/15879225/pexels-photo-15879225.jpeg?auto=compress&cs=tinysrgb&w=800';">
              </div>
              <?php endif; ?>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <!-- ================================================
             MORE TRIPS (dynamic — never shows current trip)
        ================================================ -->
        <div class="mt-12 pt-8 border-t border-gray-200">
          <h3 class="font-display font-bold text-gray-800 mb-6 uppercase tracking-wider text-sm">More trips to discover</h3>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <?php foreach ($relatedTrips as $relId => $relTrip):
              $relDiscount = round((($relTrip['original_price'] - $relTrip['sale_price']) / $relTrip['original_price']) * 100);
            ?>
            <a href="trip.php?id=<?php echo $relId; ?>" class="block bg-white border border-gray-200 rounded-2xl overflow-hidden hover:shadow-lg transition-shadow">
              <div class="h-40 relative">
                <img src="<?php echo htmlspecialchars($relTrip['images'][0]); ?>" class="w-full h-full object-cover" alt="<?php echo htmlspecialchars($relTrip['title']); ?>">
                <div class="absolute top-3 left-3 bg-black text-white text-[11px] font-bold px-2.5 py-1 rounded-full">
                  -<?php echo $relDiscount; ?>% off
                </div>
              </div>
              <div class="p-5">
                <p class="text-sm text-gray-500 line-through mb-1">From ₹<?php echo number_format($relTrip['original_price']); ?></p>
                <p class="font-extrabold text-[#1a1a1a] text-xl font-display mb-2">₹<?php echo number_format($relTrip['sale_price']); ?></p>
                <h4 class="font-bold text-[16px] mb-2 leading-tight"><?php echo htmlspecialchars($relTrip['title']); ?></h4>
                <p class="text-sm text-gray-500"><?php echo htmlspecialchars($relTrip['subtitle']); ?></p>
              </div>
            </a>
            <?php endforeach; ?>
          </div>
        </div>

      </div><!-- /Left Column -->

      <!-- ======================================================
           RIGHT SIDEBAR
      ====================================================== -->
      <div class="w-full lg:w-1/3">
        <div class="sticky top-[120px] bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">

          <div class="flex items-center gap-2 text-sm text-gray-500 font-medium mb-1">
            <span class="line-through">₹<?php echo number_format($currentTrip['original_price']); ?></span>
          </div>

          <div class="flex items-center gap-3 mb-2">
            <span class="text-3xl font-display font-extrabold text-[#1a1a1a]">
              ₹<?php echo number_format($currentTrip['sale_price']); ?><span class="text-lg font-medium text-gray-500">/person</span>
            </span>
            <span class="bg-black text-white text-xs font-bold px-2 py-0.5 rounded-full">-<?php echo $discount; ?>%</span>
          </div>

          <p class="text-xs text-gray-500 mb-6">
            Starting at ₹<?php echo $emi; ?>/mo with No Cost EMI.
            <a href="#" class="underline">Learn more</a>
          </p>

          <!-- Flash Sale Block -->
          <?php if ($currentTrip['is_flash_sale']): ?>
          <div class="bg-[#1a1a1a] text-white rounded-xl p-5 mb-6 relative overflow-hidden">
            <div class="absolute right-0 top-0 w-16 h-16 bg-[#f8d03f] opacity-20 rounded-bl-[100px]"></div>
            <div class="flex items-center gap-2 text-[#f8d03f] font-bold text-lg mb-1">
              Flash Sale <i data-lucide="zap" class="w-4 h-4"></i>
            </div>
            <p class="text-sm text-gray-300 font-medium mb-4">Limited time deals on this trip.</p>
            <div class="flex gap-2">
              <span class="bg-white/10 border border-white/20 rounded-full px-3 py-1 text-xs font-semibold flex items-center gap-1.5">
                <i data-lucide="clock" class="w-3.5 h-3.5"></i> 4 days left
              </span>
              <span class="bg-white/10 border border-white/20 rounded-full px-3 py-1 text-xs font-semibold flex items-center gap-1.5">
                <i data-lucide="flame" class="w-3.5 h-3.5 text-orange-400"></i> Selling fast
              </span>
            </div>
          </div>
          <?php endif; ?>

          <!-- Best Price Guarantee -->
          <div class="bg-blue-50/50 border border-blue-100 rounded-xl p-4 flex items-center justify-between mb-8">
            <a href="#" class="text-sm font-semibold text-blue-700 underline underline-offset-2">Best Price Guarantee</a>
            <i data-lucide="shield-check" class="w-5 h-5 text-blue-600"></i>
          </div>

          <!-- CTA Buttons -->
          <a href="booking.php?id=<?php echo $tripId; ?>" class="block w-full bg-black hover:bg-black/90 text-white text-center font-bold py-4 rounded-full text-lg shadow-lg mb-4 transition-transform active:scale-95">
            See dates and prices
          </a>

          <div class="flex items-center justify-center gap-3 mb-6 bg-gray-50 rounded-xl py-3 border border-gray-100">
            <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?q=80&w=150" class="w-8 h-8 rounded-full border-2 border-white shadow-sm object-cover" alt="Expert">
            <div class="text-sm">
              <span class="text-gray-500 font-medium">Book with an expert:</span>
              <a href="tel:+9118001234567" class="font-bold text-[#1a1a1a]"> 1800-123-4567</a>
            </div>
          </div>

          <div class="flex gap-3">
            <button class="flex-1 border-2 border-gray-200 hover:border-black hover:bg-gray-50 transition-colors text-[#1a1a1a] font-semibold text-sm py-3 rounded-full text-center">
              Get PDF Itinerary
            </button>
            <button class="flex-1 border-2 border-gray-200 hover:border-black hover:bg-gray-50 transition-colors text-[#1a1a1a] font-semibold text-sm py-3 rounded-full text-center">
              Save to wishlist
            </button>
          </div>

          <!-- Social Links -->
          <div class="flex items-center justify-center gap-4 mt-8 pt-6 border-t border-gray-100">
            <i data-lucide="facebook"  class="w-4 h-4 text-gray-400 hover:text-black cursor-pointer"></i>
            <i data-lucide="twitter"   class="w-4 h-4 text-gray-400 hover:text-black cursor-pointer"></i>
            <i data-lucide="instagram" class="w-4 h-4 text-gray-400 hover:text-black cursor-pointer"></i>
            <i data-lucide="link"      class="w-4 h-4 text-gray-400 hover:text-black cursor-pointer"></i>
          </div>

        </div>
      </div><!-- /Sidebar -->

    </div><!-- /Row -->
  </div><!-- /Container -->
</main>

<style>
.is-active > div.rounded-full {
    background-color: #1a1a1a !important;
    border-color: #1a1a1a !important;
}
.is-active > div.rounded-full.bg-gray-300 {
    background-color: white !important;
    border-color: #e5e7eb !important;
}
</style>

<?php include 'includes/footer.php'; ?>
