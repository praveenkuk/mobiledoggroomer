<?php

/*
 * Hand-written county copy: one intro paragraph and two county-specific FAQs per county.
 * Keep facts to general, well-known geography. No prices, no claims about specific businesses.
 * Keys are county slugs. The data-driven sentences (area counts, top areas) are added in code.
 */

return [

    'shared_faqs' => [
        ['What is a mobile dog groomer?', 'A mobile dog groomer travels to your home in a van or trailer fitted with a bath, grooming table and dryer, so your dog is groomed outside your front door. There is no car journey and no waiting in a salon kennel, which many dogs find calmer.'],
        ['How do I choose a mobile groomer?', 'Compare their Google reviews and how recent they are, check that they cover your postcode, and ask what the quote includes. It is also reasonable to ask whether they are insured and how they handle nervous dogs or tricky coats. Most will happily talk it through before you book.'],
        ['Do I need to provide water or power?', 'Many vans carry their own water and a generator, but some ask for a power socket or a parking space close to your door. Ask when you book so there are no surprises on the day.'],
        ['How do the ratings on this site work?', 'Ratings and review counts come from each business’s Google listing, and the date they were last checked is shown. We only show a star score once a business has five or more Google reviews, and every profile links to its live Google page so you can read the newest reviews.'],
        ['Does a listing mean you recommend the groomer?', 'No. Listings are not an endorsement and we do not inspect businesses. “Claimed by owner” means the owner has confirmed and manages the profile. Always check reviews, ask questions, and meet your groomer before you commit.'],
    ],

    'counties' => [

        'berkshire' => [
            'intro' => 'Berkshire stretches along the Thames Valley, from Reading, Bracknell and Slough to Newbury, Maidenhead and Windsor. Many households here work long or commuting hours, which is where a groomer who comes to your door can save real time. Towns are close together and well connected, but villages further out are not, so it is worth checking that a groomer covers your postcode before you get in touch.',
            'faqs' => [
                ['Do Berkshire groomers cover villages as well as the main towns?', 'Many do, but coverage varies. A groomer based in Reading or Newbury may travel to nearby villages, while others stick to a smaller area. Ask whether they cover your postcode and whether travel changes the quote.'],
                ['Can I book around a commute?', 'Many mobile groomers offer morning, daytime and sometimes weekend slots. If you will be out, ask whether you need to be home for the whole visit or just at the start and end.'],
            ],
        ],

        'buckinghamshire' => [
            'intro' => 'Buckinghamshire mixes busy towns such as High Wycombe, Aylesbury, Amersham and Milton Keynes with Chilterns villages and country lanes. Dogs here often come home muddy from woodland and field walks, so regular grooming is a practical part of life. Because many homes sit down lanes or in small villages, it helps to tell your groomer exactly where to park the van.',
            'faqs' => [
                ['I live down a narrow lane. Can a mobile groomer still come?', 'Usually yes, but vans need room to park near your door. Tell the groomer about access, such as a narrow lane, gravel drive or shared driveway, when you book.'],
                ['Is mobile grooming useful after muddy countryside walks?', 'Many owners book a regular bath and brush to keep coats manageable. Mention how muddy your dog gets so the groomer can plan enough time.'],
            ],
        ],

        'cambridgeshire' => [
            'intro' => 'Cambridgeshire covers the city of Cambridge, Peterborough, Ely, Huntingdon and many flat, spread-out fenland villages. In Cambridge itself, narrow streets and limited parking are the main practical questions, while in the villages the distance between customers matters more. Either way, it pays to ask early whether a groomer covers your area.',
            'faqs' => [
                ['Will a mobile groomer find parking in Cambridge city centre?', 'It can be tricky in central areas with restricted parking. Tell your groomer your exact address and any parking rules on your street so they can plan.'],
                ['How far do groomers travel across the fens and villages?', 'It depends on the business. Some travel widely, others keep to a set radius. Ask for their service area and whether outlying villages cost more.'],
            ],
        ],

        'cheshire' => [
            'intro' => 'Cheshire combines towns such as Chester, Warrington, Crewe, Macclesfield and Northwich with a lot of rural village life and country walking. A mobile groomer can fit around busy family routines, and suits dogs that find salons stressful. Because Cheshire borders Merseyside, Greater Manchester and Wales, some groomers cover several areas, so it is worth asking who services your postcode.',
            'faqs' => [
                ['Do groomers based in neighbouring counties cover Cheshire?', 'Some do, particularly near the borders with Merseyside and Greater Manchester. If a groomer you like is listed under another county, ask whether they come to you.'],
                ['Can I book regular visits?', 'Many groomers offer repeat bookings every few weeks. Ask how they handle rebooking and what they need from you between visits.'],
            ],
        ],

        'city-of-bristol' => [
            'intro' => 'Bristol is a hilly, densely built city, with many terraced streets and flats where parking can be tight. That makes the practical details of a mobile groomer’s visit worth thinking about: where the van will park and whether your street has resident permits. A groomer who comes to you can still be a convenient choice, especially for owners without a car.',
            'faqs' => [
                ['I live in a flat or on a street with permit parking. Can a mobile groomer still visit?', 'Often yes, but tell the groomer your address and parking situation when you book. They may need a space or a visitor permit close to your door.'],
                ['Do mobile groomers cover areas just outside Bristol?', 'Many cover neighbouring areas as well, but each business sets its own limits. Ask whether your postcode is included.'],
            ],
        ],

        'devon' => [
            'intro' => 'Devon is a large, mostly rural county with the cities of Exeter and Plymouth, the Torbay towns, Exmouth, Barnstaple and a long coastline. Dogs here spend a lot of time on beaches, moorland and farm paths, and salt, sand and mud all end up in the coat. With such long distances between places, checking a groomer’s service area is the most useful first step.',
            'faqs' => [
                ['How far will a Devon groomer travel?', 'Distances are long, so many groomers focus on one part of the county. Ask for their service area and whether remote locations cost extra.'],
                ['Can mobile grooming help after beach and moorland walks?', 'A bath and brush can help with sand, salt and mud. Tell the groomer what your dog has been rolling in so they allow enough time.'],
            ],
        ],

        'essex' => [
            'intro' => 'Essex has a mix of big towns and cities, including Chelmsford, Colchester, Southend-on-Sea, Basildon and Harlow, plus coastline and countryside. Many households commute towards London, so appointments that fit around the working day matter. Competition between groomers is healthy in the larger towns, which makes comparing reviews especially useful.',
            'faqs' => [
                ['Are evening or weekend appointments available?', 'Some groomers offer them, but many fill up quickly. Ask about availability and how far ahead you need to book.'],
                ['Do mobile groomers cover the Essex coast and villages?', 'Coverage differs by business. Check that your postcode is included before you enquire.'],
            ],
        ],

        'greater-london' => [
            'intro' => 'London has more dogs, flats and terraced streets than anywhere else in the country, and parking is often the main practical question for a mobile groomer. Many Londoners do not have a driveway or a car, so a groomer who comes to you can be a real convenience. Because boroughs are close together, plenty of groomers cover several areas.',
            'faqs' => [
                ['I live in a flat without a driveway. Can a mobile groomer still visit?', 'Often yes, but tell them early. They need somewhere to park near your door, and they may need a permit or a visitor space on controlled streets.'],
                ['Do groomers cover several London boroughs?', 'Many do, and some work across outer boroughs and the surrounding counties. Ask whether your postcode is within their area and whether travel affects the quote.'],
            ],
        ],

        'greater-manchester' => [
            'intro' => 'Greater Manchester covers ten boroughs, including Manchester, Salford, Bolton, Stockport, Oldham, Rochdale, Bury, Wigan, Trafford and Tameside. It is a large urban area with moorland on its edges, so you will find both city flats and houses with gardens. Groomers often cover several neighbouring boroughs, so it is worth looking beyond your own town.',
            'faqs' => [
                ['Do groomers cover more than one borough?', 'Many do, especially around neighbouring towns. Ask whether your postcode is within their service area.'],
                ['Is mobile grooming practical if I live in a city flat?', 'It can be, provided the van can park close to your home. Let the groomer know about parking and access when you book.'],
            ],
        ],

        'hampshire' => [
            'intro' => 'Hampshire runs from the cities of Southampton, Portsmouth and Winchester to Basingstoke, Farnborough, Andover and the New Forest. There is plenty of open countryside, forest and coast for dogs to get dirty in, and a good mix of town and village homes. Service areas vary, so check that a groomer includes your postcode.',
            'faqs' => [
                ['Do groomers cover the New Forest and rural Hampshire?', 'Some do, though rural locations may mean longer travel. Ask whether your village is within their area.'],
                ['Can mobile grooming work for dogs that find salons stressful?', 'Many owners choose it for that reason, as the dog is groomed in a quieter, one-to-one setting. Tell the groomer about any nerves so they can plan.'],
            ],
        ],

        'hertfordshire' => [
            'intro' => 'Hertfordshire sits just north of London, with towns such as St Albans, Watford, Hemel Hempstead, Stevenage and Hertford. Many people commute, so a groomer who comes to you saves a trip across town. Places are close together, so groomers often cover several neighbouring towns and villages.',
            'faqs' => [
                ['Do Hertfordshire groomers also cover north London?', 'Some travel across the border, and some Greater London groomers cover southern Hertfordshire. Ask whether your postcode is included.'],
                ['How far ahead should I book?', 'Popular groomers often have waiting lists, particularly for regular slots. Ask about availability early.'],
            ],
        ],

        'kent' => [
            'intro' => 'Kent stretches from the Thames estuary to the Channel coast, taking in Canterbury, Maidstone, Medway, Ashford, Folkestone and Thanet. There is a lot of coast and countryside, plus many market towns and villages. Groomers here often cover a handful of neighbouring areas, so the list for your town may include businesses based a few miles away.',
            'faqs' => [
                ['Do groomers cover rural Kent and the coast?', 'Many do, but each sets its own area. Ask whether your village or coastal town is included.'],
                ['Is mobile grooming useful for dogs that love the beach?', 'A bath and brush can help with sand and salt in the coat. Let the groomer know so they can allow for it.'],
            ],
        ],

        'lancashire' => [
            'intro' => 'Lancashire includes Preston, Blackburn, Blackpool, Burnley, Lancaster and the Ribble Valley, with moorland, coast and plenty of walking country. It is a large, varied county, and service areas matter. A groomer based in one town may reach nearby villages, but not the other side of the county.',
            'faqs' => [
                ['How wide an area do Lancashire groomers cover?', 'It varies a lot, from a single town to several. Ask for their area and whether outlying villages cost more.'],
                ['Do groomers visit the coast and the Ribble Valley?', 'Many travel to both, but check your postcode with the groomer before booking.'],
            ],
        ],

        'leicestershire' => [
            'intro' => 'Leicestershire has the city of Leicester, the towns of Loughborough, Hinckley, Melton Mowbray and Market Harborough, and a lot of countryside in between. A mobile groomer can suit busy households and rural owners alike. Because villages are spread out, coverage is the key question to ask.',
            'faqs' => [
                ['Do groomers cover villages around Leicester?', 'Many do, but each has its own limits. Ask whether your postcode is included.'],
                ['Can I book regular grooming visits?', 'Most groomers will arrange repeat visits every few weeks. Ask how they handle rebooking.'],
            ],
        ],

        'merseyside' => [
            'intro' => 'Merseyside covers Liverpool, the Wirral, Sefton, St Helens and Knowsley, with a long stretch of coast and a lot of terraced and suburban streets. Mobile groomers suit owners who prefer not to drive, and dogs that dislike salons. Neighbouring areas are close, so groomers often cover several districts.',
            'faqs' => [
                ['Do groomers cover both Liverpool and the Wirral?', 'Some do, though the river means travel between them can be long. Ask whether your side of the Mersey is covered.'],
                ['Is mobile grooming practical on terraced streets?', 'Usually, if the van can park close by. Tell the groomer about parking when you book.'],
            ],
        ],

        'norfolk' => [
            'intro' => 'Norfolk is a large, rural county with the city of Norwich, King’s Lynn, Great Yarmouth, Thetford, the coast and the Broads. Distances between places can be long, so many groomers focus on one part of the county. Checking that a groomer covers your village is the sensible first step.',
            'faqs' => [
                ['How far will Norfolk groomers travel?', 'Many stick to a particular area to keep travel manageable. Ask for their service area and whether remote places cost extra.'],
                ['Does mobile grooming help after coastal and Broads walks?', 'A bath and brush can deal with mud, sand and salt. Tell the groomer what to expect so they plan enough time.'],
            ],
        ],

        'nottinghamshire' => [
            'intro' => 'Nottinghamshire includes the city of Nottingham, the towns of Mansfield, Newark, Worksop and Beeston, and Sherwood Forest country. Dogs here have plenty of woodland and parkland to explore, and plenty of reason to need a wash afterwards. Groomers often cover several nearby towns, so look at neighbouring areas too.',
            'faqs' => [
                ['Do groomers cover Nottingham and the surrounding towns?', 'Many do. Ask whether your postcode is within their service area.'],
                ['Can a mobile groomer deal with muddy woodland dogs?', 'Yes, a bath and brush is a common booking. Mention how muddy your dog tends to get so they allow enough time.'],
            ],
        ],

        'oxfordshire' => [
            'intro' => 'Oxfordshire has the city of Oxford, the towns of Banbury, Bicester, Witney and Abingdon, and Cotswold villages on its western edge. Central Oxford has narrow streets and limited parking, while villages have their own access quirks. A groomer who knows the area will usually ask about parking before they arrive.',
            'faqs' => [
                ['Can a mobile groomer visit central Oxford?', 'Often yes, but parking restrictions apply in some areas. Give your exact address and parking details when you book.'],
                ['Do groomers cover Cotswold villages?', 'Some do, though service areas vary. Check that your village is included.'],
            ],
        ],

        'south-yorkshire' => [
            'intro' => 'South Yorkshire covers Sheffield, Doncaster, Rotherham and Barnsley, with the Peak District close to the west. Sheffield is famously hilly, and many homes here are on steep streets. It is worth telling your groomer about your street and parking, and asking how far their service area stretches.',
            'faqs' => [
                ['Can a mobile groomer manage steep streets?', 'Usually, as long as the van can park safely nearby. Tell them about gradients and parking when you book.'],
                ['Do groomers cover the edges of the Peak District?', 'Some travel to the outskirts. Check that your postcode is included.'],
            ],
        ],

        'suffolk' => [
            'intro' => 'Suffolk has Ipswich, Bury St Edmunds, Lowestoft, Felixstowe and Sudbury, along with a quiet coast and many small villages. It is a largely rural county, so service area is the most useful thing to check. Some groomers cover a wide stretch, while others stay close to one town.',
            'faqs' => [
                ['Do Suffolk groomers cover small villages and the coast?', 'Many do, but travel affects availability. Ask whether your village is within their area.'],
                ['How often do dogs need grooming?', 'It depends on the coat. Your groomer can suggest a routine, from every few weeks to a few times a year.'],
            ],
        ],

        'surrey' => [
            'intro' => 'Surrey includes Guildford, Woking, Epsom, Reigate, Farnham and the Surrey Hills, and sits close to London. Many owners here are busy commuters, and a groomer who comes to you can be easier than a salon trip. Because towns are close together, groomers often cover several neighbouring areas.',
            'faqs' => [
                ['Do Surrey groomers also cover south-west London?', 'Some do, particularly near the border. Check that your postcode is within their area.'],
                ['Can I book around a working day?', 'Many groomers offer flexible slots. Ask whether you need to be home throughout the visit.'],
            ],
        ],

        'tyne-and-wear' => [
            'intro' => 'Tyne and Wear covers Newcastle, Gateshead, Sunderland, North Tyneside and South Tyneside, with a stretch of coast and the Tyne and Wear rivers. It is a compact, built-up area, so groomers often cover several towns. Check that yours includes your postcode.',
            'faqs' => [
                ['Do groomers cover both sides of the Tyne?', 'Some do. Ask whether your postcode is included, particularly if you live near the river or the coast.'],
                ['Does mobile grooming suit a busy household?', 'Many owners find it convenient. Ask about appointment times and whether you must be home throughout.'],
            ],
        ],

        'warwickshire' => [
            'intro' => 'Warwickshire includes Warwick, Leamington Spa, Stratford-upon-Avon, Nuneaton and Rugby, plus market towns and villages in between. Many owners here live a short drive from larger cities, so groomers often cover areas on the edge of the county. Check that your village is included before you get in touch.',
            'faqs' => [
                ['Do Warwickshire groomers cover Coventry and Birmingham borders?', 'Some do, especially around the county edges. Ask whether your postcode is covered.'],
                ['How do I find a groomer for a nervous dog?', 'Look for a groomer who describes how they handle anxious dogs, and mention your dog’s nerves when you enquire.'],
            ],
        ],

        'west-midlands' => [
            'intro' => 'The West Midlands is a large urban area covering Birmingham, Coventry, Wolverhampton, Dudley, Walsall, Solihull and West Bromwich. Towns run into one another, so groomers often cover several districts. Parking on terraced streets and in flats is the main practical point to raise when you book.',
            'faqs' => [
                ['Do groomers cover several Black Country and Birmingham areas?', 'Many do. Ask whether your postcode is within their area.'],
                ['Is mobile grooming practical in a flat or terraced street?', 'Usually, if the van can park close by. Tell the groomer about parking when you book.'],
            ],
        ],

        'west-yorkshire' => [
            'intro' => 'West Yorkshire includes Leeds, Bradford, Wakefield, Huddersfield and Halifax, with Pennine moorland right on the doorstep. Dogs here are often walked on hills and moors, so regular grooming helps keep coats clean. Towns are close together, so many groomers cover several of them.',
            'faqs' => [
                ['Do groomers cover Leeds and Bradford?', 'Many cover both, though service areas vary. Ask whether your postcode is included.'],
                ['Can a mobile groomer deal with muddy moorland dogs?', 'Yes, baths and brushing are common bookings. Mention how dirty your dog gets so they allow enough time.'],
            ],
        ],

    ],
];
