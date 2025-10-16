<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class WorldLocationsSeeder extends Seeder
{
    /**
     * Run the database seeds for all global locations - countries, states, and cities
     *
     * @return void
     */
    public function run(): void
    {
        // Clear existing data
        DB::table('cities')->delete();
        DB::table('states')->delete();
        DB::table('countries')->delete();

        $now = Carbon::now();

        // Comprehensive world locations data
        $worldData = [
            "Brazil" => [
                "states" => [
                    "Acre" => ["Rio Branco", "Cruzeiro do Sul", "Sena Madureira", "Tarauacá", "Feijó"],
                    "Alagoas" => ["Maceió", "Arapiraca", "Palmeira dos Índios", "Rio Largo", "Penedo"],
                    "Amazonas" => ["Manaus", "Parintins", "Itacoatiara", "Manacapuru", "Coari"],
                    "Amapá" => ["Macapá", "Santana", "Laranjal do Jari", "Oiapoque", "Mazagão"],
                    "Bahia" => ["Salvador", "Feira de Santana", "Vitória da Conquista", "Camaçari", "Itabuna", "Juazeiro"],
                    "Ceará" => ["Fortaleza", "Caucaia", "Juazeiro do Norte", "Maracanaú", "Sobral", "Crato"],
                    "Distrito Federal" => ["Brasília", "Taguatinga", "Ceilândia", "Samambaia", "Planaltina"],
                    "Espírito Santo" => ["Vitória", "Vila Velha", "Serra", "Cariacica", "Cachoeiro de Itapemirim"],
                    "Goiás" => ["Goiânia", "Aparecida de Goiânia", "Anápolis", "Rio Verde", "Luziânia"],
                    "Maranhão" => ["São Luís", "Imperatriz", "São José de Ribamar", "Timon", "Caxias"],
                    "Minas Gerais" => ["Belo Horizonte", "Uberlândia", "Contagem", "Juiz de Fora", "Betim", "Montes Claros"],
                    "Mato Grosso do Sul" => ["Campo Grande", "Dourados", "Três Lagoas", "Corumbá", "Ponta Porã"],
                    "Mato Grosso" => ["Cuiabá", "Várzea Grande", "Rondonópolis", "Sinop", "Tangará da Serra"],
                    "Pará" => ["Belém", "Ananindeua", "Santarém", "Marabá", "Parauapebas", "Castanhal"],
                    "Paraíba" => ["João Pessoa", "Campina Grande", "Santa Rita", "Patos", "Bayeux"],
                    "Pernambuco" => ["Recife", "Jaboatão dos Guararapes", "Olinda", "Caruaru", "Petrolina"],
                    "Piauí" => ["Teresina", "Parnaíba", "Picos", "Piripiri", "Floriano"],
                    "Paraná" => ["Curitiba", "Londrina", "Maringá", "Ponta Grossa", "Cascavel", "São José dos Pinhais"],
                    "Rio de Janeiro" => ["Rio de Janeiro", "São Gonçalo", "Duque de Caxias", "Nova Iguaçu", "Niterói", "Belford Roxo"],
                    "Rio Grande do Norte" => ["Natal", "Mossoró", "Parnamirim", "São Gonçalo do Amarante", "Macaíba"],
                    "Rondônia" => ["Porto Velho", "Ji-Paraná", "Ariquemes", "Vilhena", "Cacoal"],
                    "Roraima" => ["Boa Vista", "Rorainópolis", "Caracaraí", "Alto Alegre", "Mucajaí"],
                    "Rio Grande do Sul" => ["Porto Alegre", "Caxias do Sul", "Pelotas", "Canoas", "Santa Maria", "Gravataí"],
                    "Santa Catarina" => ["Florianópolis", "Joinville", "Blumenau", "São José", "Criciúma", "Chapecó"],
                    "Sergipe" => ["Aracaju", "Nossa Senhora do Socorro", "Lagarto", "Itabaiana", "São Cristóvão"],
                    "São Paulo" => ["São Paulo", "Guarulhos", "Campinas", "São Bernardo do Campo", "Santo André", "Osasco", "Ribeirão Preto"],
                    "Tocantins" => ["Palmas", "Araguaína", "Gurupi", "Porto Nacional", "Paraíso do Tocantins"]
                ]
            ],
            "Canada" => [
                "states" => [
                    "Alberta" => ["Calgary", "Edmonton", "Red Deer", "Lethbridge", "Medicine Hat"],
                    "British Columbia" => ["Vancouver", "Victoria", "Surrey", "Burnaby", "Richmond"],
                    "Manitoba" => ["Winnipeg", "Brandon", "Steinbach", "Thompson", "Portage la Prairie"],
                    "New Brunswick" => ["Fredericton", "Saint John", "Moncton", "Bathurst", "Edmundston"],
                    "Newfoundland and Labrador" => ["St. Johns", "Mount Pearl", "Corner Brook", "Conception Bay South"],
                    "Northwest Territories" => ["Yellowknife", "Hay River", "Inuvik", "Fort Smith"],
                    "Nova Scotia" => ["Halifax", "Sydney", "Truro", "New Glasgow", "Glace Bay"],
                    "Nunavut" => ["Iqaluit", "Rankin Inlet", "Arviat", "Baker Lake"],
                    "Ontario" => ["Toronto", "Ottawa", "Hamilton", "London", "Kitchener", "Windsor", "Mississauga"],
                    "Prince Edward Island" => ["Charlottetown", "Summerside", "Stratford", "Cornwall"],
                    "Quebec" => ["Montreal", "Quebec City", "Laval", "Gatineau", "Longueuil", "Sherbrooke"],
                    "Saskatchewan" => ["Saskatoon", "Regina", "Prince Albert", "Moose Jaw", "Swift Current"],
                    "Yukon" => ["Whitehorse", "Dawson City", "Watson Lake", "Haines Junction"]
                ]
            ],
            "United States" => [
                "states" => [
                    "Alabama" => ["Birmingham", "Montgomery", "Mobile", "Huntsville", "Tuscaloosa"],
                    "Alaska" => ["Anchorage", "Fairbanks", "Juneau", "Sitka", "Ketchikan"],
                    "Arizona" => ["Phoenix", "Tucson", "Mesa", "Chandler", "Scottsdale"],
                    "Arkansas" => ["Little Rock", "Fort Smith", "Fayetteville", "Springdale", "Jonesboro"],
                    "California" => ["Los Angeles", "San Francisco", "San Diego", "Sacramento", "San Jose", "Oakland", "Fresno"],
                    "Colorado" => ["Denver", "Colorado Springs", "Aurora", "Fort Collins", "Lakewood"],
                    "Connecticut" => ["Hartford", "New Haven", "Stamford", "Waterbury", "Norwalk"],
                    "Delaware" => ["Wilmington", "Dover", "Newark", "Middletown", "Smyrna"],
                    "Florida" => ["Miami", "Orlando", "Tampa", "Jacksonville", "Tallahassee", "St. Petersburg"],
                    "Georgia" => ["Atlanta", "Augusta", "Columbus", "Savannah", "Macon"],
                    "Hawaii" => ["Honolulu", "Hilo", "Kailua-Kona", "Kaneohe", "Waipahu"],
                    "Idaho" => ["Boise", "Meridian", "Nampa", "Idaho Falls", "Pocatello"],
                    "Illinois" => ["Chicago", "Springfield", "Peoria", "Rockford", "Aurora"],
                    "Indiana" => ["Indianapolis", "Fort Wayne", "Evansville", "South Bend", "Carmel"],
                    "Iowa" => ["Des Moines", "Cedar Rapids", "Davenport", "Sioux City", "Waterloo"],
                    "Kansas" => ["Wichita", "Overland Park", "Kansas City", "Topeka", "Olathe"],
                    "Kentucky" => ["Louisville", "Lexington", "Bowling Green", "Owensboro", "Covington"],
                    "Louisiana" => ["New Orleans", "Baton Rouge", "Shreveport", "Lafayette", "Lake Charles"],
                    "Maine" => ["Portland", "Lewiston", "Bangor", "South Portland", "Auburn"],
                    "Maryland" => ["Baltimore", "Frederick", "Rockville", "Gaithersburg", "Bowie"],
                    "Massachusetts" => ["Boston", "Worcester", "Springfield", "Lowell", "Cambridge"],
                    "Michigan" => ["Detroit", "Grand Rapids", "Warren", "Sterling Heights", "Lansing"],
                    "Minnesota" => ["Minneapolis", "Saint Paul", "Rochester", "Duluth", "Bloomington"],
                    "Mississippi" => ["Jackson", "Gulfport", "Southaven", "Hattiesburg", "Biloxi"],
                    "Missouri" => ["Kansas City", "St. Louis", "Springfield", "Columbia", "Independence"],
                    "Montana" => ["Billings", "Missoula", "Great Falls", "Bozeman", "Butte"],
                    "Nebraska" => ["Omaha", "Lincoln", "Bellevue", "Grand Island", "Kearney"],
                    "Nevada" => ["Las Vegas", "Henderson", "Reno", "North Las Vegas", "Sparks"],
                    "New Hampshire" => ["Manchester", "Nashua", "Concord", "Derry", "Rochester"],
                    "New Jersey" => ["Newark", "Jersey City", "Paterson", "Elizabeth", "Edison"],
                    "New Mexico" => ["Albuquerque", "Las Cruces", "Rio Rancho", "Santa Fe", "Roswell"],
                    "New York" => ["New York City", "Buffalo", "Rochester", "Syracuse", "Albany"],
                    "North Carolina" => ["Charlotte", "Raleigh", "Greensboro", "Durham", "Winston-Salem"],
                    "North Dakota" => ["Fargo", "Bismarck", "Grand Forks", "Minot", "West Fargo"],
                    "Ohio" => ["Columbus", "Cleveland", "Cincinnati", "Toledo", "Akron"],
                    "Oklahoma" => ["Oklahoma City", "Tulsa", "Norman", "Broken Arrow", "Lawton"],
                    "Oregon" => ["Portland", "Salem", "Eugene", "Gresham", "Hillsboro"],
                    "Pennsylvania" => ["Philadelphia", "Pittsburgh", "Allentown", "Erie", "Reading"],
                    "Rhode Island" => ["Providence", "Warwick", "Cranston", "Pawtucket", "East Providence"],
                    "South Carolina" => ["Columbia", "Charleston", "North Charleston", "Mount Pleasant", "Rock Hill"],
                    "South Dakota" => ["Sioux Falls", "Rapid City", "Aberdeen", "Brookings", "Watertown"],
                    "Tennessee" => ["Nashville", "Memphis", "Knoxville", "Chattanooga", "Clarksville"],
                    "Texas" => ["Houston", "Dallas", "San Antonio", "Austin", "Fort Worth", "El Paso"],
                    "Utah" => ["Salt Lake City", "West Valley City", "Provo", "West Jordan", "Orem"],
                    "Vermont" => ["Burlington", "South Burlington", "Rutland", "Barre", "Montpelier"],
                    "Virginia" => ["Virginia Beach", "Norfolk", "Chesapeake", "Richmond", "Newport News"],
                    "Washington" => ["Seattle", "Spokane", "Tacoma", "Vancouver", "Bellevue"],
                    "West Virginia" => ["Charleston", "Huntington", "Morgantown", "Parkersburg", "Wheeling"],
                    "Wisconsin" => ["Milwaukee", "Madison", "Green Bay", "Kenosha", "Racine"],
                    "Wyoming" => ["Cheyenne", "Casper", "Laramie", "Gillette", "Rock Springs"]
                ]
            ],
            "France" => [
                "states" => [
                    "Île-de-France" => ["Paris", "Boulogne-Billancourt", "Saint-Denis", "Argenteuil", "Montreuil"],
                    "Provence-Alpes-Côte d'Azur" => ["Marseille", "Nice", "Toulon", "Aix-en-Provence", "Antibes"],
                    "Auvergne-Rhône-Alpes" => ["Lyon", "Saint-Étienne", "Grenoble", "Villeurbanne", "Clermont-Ferrand"],
                    "Nouvelle-Aquitaine" => ["Bordeaux", "Limoges", "Poitiers", "La Rochelle", "Pau"],
                    "Occitanie" => ["Toulouse", "Montpellier", "Nîmes", "Perpignan", "Béziers"],
                    "Hauts-de-France" => ["Lille", "Amiens", "Roubaix", "Tourcoing", "Calais"],
                    "Grand Est" => ["Strasbourg", "Reims", "Metz", "Nancy", "Mulhouse"],
                    "Normandy" => ["Le Havre", "Rouen", "Caen", "Cherbourg-en-Cotentin", "Évreux"],
                    "Brittany" => ["Rennes", "Brest", "Quimper", "Lorient", "Vannes"],
                    "Pays de la Loire" => ["Nantes", "Angers", "Le Mans", "Saint-Nazaire", "Cholet"],
                    "Centre-Val de Loire" => ["Orléans", "Tours", "Bourges", "Blois", "Chartres"],
                    "Bourgogne-Franche-Comté" => ["Dijon", "Besançon", "Belfort", "Chalon-sur-Saône", "Nevers"],
                    "Corsica" => ["Ajaccio", "Bastia", "Porto-Vecchio", "Calvi", "Corte"]
                ]
            ],
            "Germany" => [
                "states" => [
                    "Bavaria" => ["Munich", "Nuremberg", "Augsburg", "Würzburg", "Regensburg"],
                    "North Rhine-Westphalia" => ["Cologne", "Düsseldorf", "Dortmund", "Essen", "Duisburg"],
                    "Baden-Württemberg" => ["Stuttgart", "Mannheim", "Karlsruhe", "Freiburg", "Heidelberg"],
                    "Lower Saxony" => ["Hanover", "Braunschweig", "Osnabrück", "Oldenburg", "Göttingen"],
                    "Berlin" => ["Berlin"],
                    "Hamburg" => ["Hamburg"],
                    "Hesse" => ["Frankfurt am Main", "Wiesbaden", "Kassel", "Darmstadt", "Offenbach"],
                    "Saxony" => ["Leipzig", "Dresden", "Chemnitz", "Zwickau", "Plauen"],
                    "Rhineland-Palatinate" => ["Mainz", "Ludwigshafen", "Koblenz", "Trier", "Kaiserslautern"],
                    "Schleswig-Holstein" => ["Kiel", "Lübeck", "Flensburg", "Neumünster", "Norderstedt"],
                    "Brandenburg" => ["Potsdam", "Cottbus", "Brandenburg an der Havel", "Frankfurt (Oder)"],
                    "Saxony-Anhalt" => ["Magdeburg", "Halle", "Dessau-Roßlau", "Wittenberg"],
                    "Thuringia" => ["Erfurt", "Jena", "Gera", "Weimar", "Gotha"],
                    "Mecklenburg-Vorpommern" => ["Rostock", "Schwerin", "Neubrandenburg", "Stralsund"],
                    "Saarland" => ["Saarbrücken", "Neunkirchen", "Homburg", "Völklingen"],
                    "Bremen" => ["Bremen", "Bremerhaven"]
                ]
            ],
            "Italy" => [
                "states" => [
                    "Lombardy" => ["Milan", "Bergamo", "Brescia", "Monza", "Como"],
                    "Lazio" => ["Rome", "Latina", "Guidonia Montecelio", "Fiumicino"],
                    "Campania" => ["Naples", "Salerno", "Giugliano in Campania", "Torre del Greco"],
                    "Sicily" => ["Palermo", "Catania", "Messina", "Syracuse", "Trapani"],
                    "Veneto" => ["Venice", "Verona", "Padua", "Vicenza", "Treviso"],
                    "Piedmont" => ["Turin", "Novara", "Alessandria", "Asti", "Cuneo"],
                    "Emilia-Romagna" => ["Bologna", "Modena", "Parma", "Reggio Emilia", "Ravenna"],
                    "Tuscany" => ["Florence", "Prato", "Livorno", "Arezzo", "Pisa"],
                    "Puglia" => ["Bari", "Taranto", "Foggia", "Lecce", "Brindisi"],
                    "Liguria" => ["Genoa", "La Spezia", "Savona", "Sanremo"],
                    "Calabria" => ["Reggio Calabria", "Catanzaro", "Cosenza", "Crotone"],
                    "Sardinia" => ["Cagliari", "Sassari", "Quartu Sant'Elena", "Olbia"],
                    "Marche" => ["Ancona", "Pesaro", "Fano", "Ascoli Piceno"],
                    "Abruzzo" => ["Pescara", "L'Aquila", "Teramo", "Chieti"],
                    "Friuli-Venezia Giulia" => ["Trieste", "Udine", "Pordenone", "Gorizia"],
                    "Umbria" => ["Perugia", "Terni", "Foligno", "Città di Castello"],
                    "Basilicata" => ["Potenza", "Matera", "Pisticci", "Melfi"],
                    "Molise" => ["Campobasso", "Termoli", "Isernia"],
                    "Trentino-Alto Adige" => ["Bolzano", "Trento", "Merano", "Rovereto"],
                    "Aosta Valley" => ["Aosta", "Châtillon", "Saint-Vincent"]
                ]
            ],
            "Spain" => [
                "states" => [
                    "Madrid" => ["Madrid", "Móstoles", "Alcalá de Henares", "Fuenlabrada"],
                    "Catalonia" => ["Barcelona", "Hospitalet de Llobregat", "Badalona", "Terrassa"],
                    "Valencia" => ["Valencia", "Alicante", "Castelló de la Plana", "Elche"],
                    "Andalusia" => ["Seville", "Málaga", "Córdoba", "Granada", "Jerez de la Frontera"],
                    "Galicia" => ["Vigo", "A Coruña", "Ourense", "Lugo", "Santiago de Compostela"],
                    "Basque Country" => ["Bilbao", "Vitoria-Gasteiz", "San Sebastián", "Getxo"],
                    "Castile and León" => ["Valladolid", "Burgos", "Salamanca", "León", "Palencia"],
                    "Aragon" => ["Zaragoza", "Huesca", "Teruel", "Calatayud"],
                    "Asturias" => ["Oviedo", "Gijón", "Avilés", "Langreo"],
                    "Murcia" => ["Murcia", "Cartagena", "Lorca", "Molina de Segura"],
                    "Castile-La Mancha" => ["Toledo", "Albacete", "Guadalajara", "Ciudad Real"],
                    "Extremadura" => ["Badajoz", "Cáceres", "Mérida", "Plasencia"],
                    "Balearic Islands" => ["Palma", "Calvià", "Manacor", "Inca"],
                    "Canary Islands" => ["Las Palmas", "Santa Cruz de Tenerife", "La Laguna", "Telde"],
                    "Navarre" => ["Pamplona", "Tudela", "Barañáin", "Burlada"],
                    "La Rioja" => ["Logroño", "Calahorra", "Arnedo", "Haro"],
                    "Cantabria" => ["Santander", "Torrelavega", "Castro-Urdiales", "Camargo"],
                    "Ceuta" => ["Ceuta"],
                    "Melilla" => ["Melilla"]
                ]
            ],
            "United Kingdom" => [
                "states" => [
                    "England" => ["London", "Birmingham", "Manchester", "Leeds", "Liverpool", "Sheffield", "Bristol"],
                    "Scotland" => ["Glasgow", "Edinburgh", "Aberdeen", "Dundee", "Stirling"],
                    "Wales" => ["Cardiff", "Swansea", "Newport", "Bangor", "Wrexham"],
                    "Northern Ireland" => ["Belfast", "Derry", "Lisburn", "Newtownabbey"]
                ]
            ],
            "Japan" => [
                "states" => [
                    "Tokyo" => ["Tokyo", "Shibuya", "Shinjuku", "Hachioji", "Machida"],
                    "Osaka" => ["Osaka", "Sakai", "Higashiosaka", "Hirakata"],
                    "Kyoto" => ["Kyoto", "Uji", "Kameoka", "Joyo"],
                    "Kanagawa" => ["Yokohama", "Kawasaki", "Sagamihara", "Fujisawa"],
                    "Aichi" => ["Nagoya", "Toyota", "Okazaki", "Ichinomiya"],
                    "Hokkaido" => ["Sapporo", "Asahikawa", "Hakodate", "Kushiro"],
                    "Fukuoka" => ["Fukuoka", "Kitakyushu", "Kurume", "Omuta"],
                    "Chiba" => ["Chiba", "Funabashi", "Matsudo", "Ichikawa"],
                    "Hyogo" => ["Kobe", "Himeji", "Nishinomiya", "Amagasaki"],
                    "Saitama" => ["Saitama", "Kawaguchi", "Kawagoe", "Tokorozawa"]
                ]
            ],
            "China" => [
                "states" => [
                    "Beijing" => ["Beijing", "Chaoyang", "Haidian", "Dongcheng"],
                    "Shanghai" => ["Shanghai", "Pudong", "Huangpu", "Xuhui"],
                    "Guangdong" => ["Guangzhou", "Shenzhen", "Dongguan", "Foshan", "Zhongshan"],
                    "Sichuan" => ["Chengdu", "Mianyang", "Deyang", "Nanchong"],
                    "Jiangsu" => ["Nanjing", "Suzhou", "Wuxi", "Changzhou", "Nantong"],
                    "Shandong" => ["Jinan", "Qingdao", "Yantai", "Weifang", "Zibo"],
                    "Henan" => ["Zhengzhou", "Luoyang", "Kaifeng", "Anyang", "Xinxiang"],
                    "Hubei" => ["Wuhan", "Yichang", "Xiangyang", "Jingzhou"],
                    "Zhejiang" => ["Hangzhou", "Ningbo", "Wenzhou", "Shaoxing"],
                    "Hunan" => ["Changsha", "Zhuzhou", "Xiangtan", "Hengyang"]
                ]
            ],
            "India" => [
                "states" => [
                    "Maharashtra" => ["Mumbai", "Pune", "Nagpur", "Nashik", "Aurangabad"],
                    "Delhi" => ["New Delhi", "Old Delhi", "Dwarka", "Rohini"],
                    "Karnataka" => ["Bangalore", "Mysore", "Hubli", "Mangalore", "Belgaum"],
                    "Tamil Nadu" => ["Chennai", "Coimbatore", "Madurai", "Salem", "Tiruchirapalli"],
                    "West Bengal" => ["Kolkata", "Howrah", "Durgapur", "Asansol", "Siliguri"],
                    "Gujarat" => ["Ahmedabad", "Surat", "Vadodara", "Rajkot", "Bhavnagar"],
                    "Rajasthan" => ["Jaipur", "Jodhpur", "Udaipur", "Kota", "Bikaner"],
                    "Uttar Pradesh" => ["Lucknow", "Kanpur", "Ghaziabad", "Agra", "Varanasi"],
                    "Kerala" => ["Thiruvananthapuram", "Kochi", "Kozhikode", "Thrissur"],
                    "Punjab" => ["Ludhiana", "Amritsar", "Jalandhar", "Patiala"]
                ]
            ],
            "Australia" => [
                "states" => [
                    "New South Wales" => ["Sydney", "Newcastle", "Wollongong", "Central Coast", "Maitland"],
                    "Victoria" => ["Melbourne", "Geelong", "Ballarat", "Bendigo", "Frankston"],
                    "Queensland" => ["Brisbane", "Gold Coast", "Sunshine Coast", "Townsville", "Cairns"],
                    "Western Australia" => ["Perth", "Fremantle", "Rockingham", "Mandurah", "Bunbury"],
                    "South Australia" => ["Adelaide", "Mount Gambier", "Whyalla", "Murray Bridge"],
                    "Tasmania" => ["Hobart", "Launceston", "Devonport", "Burnie"],
                    "Australian Capital Territory" => ["Canberra"],
                    "Northern Territory" => ["Darwin", "Alice Springs", "Palmerston", "Katherine"]
                ]
            ],
            "Russia" => [
                "states" => [
                    "Moscow Oblast" => ["Moscow", "Balashikha", "Khimki", "Podolsk", "Mytishchi"],
                    "Saint Petersburg" => ["Saint Petersburg", "Pushkin", "Peterhof", "Kronstadt"],
                    "Krasnodar Krai" => ["Krasnodar", "Sochi", "Novorossiysk", "Armavir"],
                    "Sverdlovsk Oblast" => ["Yekaterinburg", "Nizhniy Tagil", "Kamensk-Uralsky"],
                    "Tatarstan" => ["Kazan", "Naberezhnye Chelny", "Nizhnekamsk"],
                    "Bashkortostan" => ["Ufa", "Sterlitamak", "Salavat", "Neftekamsk"],
                    "Chelyabinsk Oblast" => ["Chelyabinsk", "Magnitogorsk", "Zlatoust"],
                    "Rostov Oblast" => ["Rostov-on-Don", "Taganrog", "Shakhty", "Novocherkassk"],
                    "Novosibirsk Oblast" => ["Novosibirsk", "Berdsk", "Iskitim"],
                    "Nizhny Novgorod Oblast" => ["Nizhny Novgorod", "Dzerzhinsk", "Arzamas"]
                ]
            ],
            "Mexico" => [
                "states" => [
                    "Mexico City" => ["Mexico City", "Ecatepec", "Guadalajara", "Puebla"],
                    "Jalisco" => ["Guadalajara", "Zapopan", "Tlaquepaque", "Tonalá"],
                    "Nuevo León" => ["Monterrey", "Guadalupe", "San Nicolás de los Garza"],
                    "Puebla" => ["Puebla", "Tehuacán", "San Martín Texmelucan"],
                    "Guanajuato" => ["León", "Irapuato", "Celaya", "Salamanca"],
                    "Chihuahua" => ["Ciudad Juárez", "Chihuahua", "Delicias"],
                    "Veracruz" => ["Veracruz", "Xalapa", "Coatzacoalcos", "Córdoba"],
                    "Baja California" => ["Tijuana", "Mexicali", "Ensenada", "Tecate"],
                    "Tamaulipas" => ["Reynosa", "Matamoros", "Nuevo Laredo", "Tampico"],
                    "Sonora" => ["Hermosillo", "Ciudad Obregón", "Nogales", "San Luis Río Colorado"]
                ]
            ],
            "Argentina" => [
                "states" => [
                    "Buenos Aires" => ["Buenos Aires", "La Plata", "Mar del Plata", "Bahía Blanca", "Tandil"],
                    "Córdoba" => ["Córdoba", "Villa María", "Río Cuarto", "San Francisco"],
                    "Santa Fe" => ["Rosario", "Santa Fe", "Rafaela", "Venado Tuerto"],
                    "Mendoza" => ["Mendoza", "San Rafael", "Godoy Cruz", "Maipú"],
                    "Tucumán" => ["San Miguel de Tucumán", "Yerba Buena", "Banda del Río Salí"],
                    "Entre Ríos" => ["Paraná", "Concordia", "Gualeguaychú", "Concepción del Uruguay"],
                    "Salta" => ["Salta", "San Ramón de la Nueva Orán", "Tartagal"],
                    "Misiones" => ["Posadas", "Oberá", "Eldorado", "Puerto Iguazú"],
                    "Chaco" => ["Resistencia", "Barranqueras", "Fontana", "Puerto Vilelas"],
                    "San Juan" => ["San Juan", "Rivadavia", "Chimbas", "Rawson"]
                ]
            ]
        ];

        // Add more countries with basic structure
        $additionalCountries = [
            "Switzerland",
            "Norway",
            "Austria",
            "Belgium",
            "Denmark",
            "Portugal",
            "Sweden",
            "Luxembourg",
            "Uruguay",
            "South Korea",
            "Romania",
            "Slovenia",
            "Hong Kong",
            "Netherlands",
            "Qatar",
            "Greece",
            "Singapore",
            "Thailand",
            "Finland",
            "Latvia",
            "Chile",
            "Colombia",
            "Peru",
            "Ecuador",
            "Morocco",
            "Indonesia",
            "South Africa",
            "Israel",
            "Ukraine",
            "Venezuela",
            "Paraguay",
            "Panama",
            "Turkey",
            "Hungary",
            "Tunisia",
            "Ireland",
            "Bulgaria",
            "New Caledonia",
            "Malaysia",
            "Suriname",
            "Czech Republic",
            "Taiwan",
            "Kazakhstan",
            "Martinique",
            "Nicaragua",
            "New Zealand",
            "Puerto Rico",
            "French Guiana"
        ];

        // First, insert countries
        $countryId = 1;
        $countries = [];

        // Insert main countries with detailed data
        foreach ($worldData as $countryName => $data) {
            $countries[] = [
                'id' => $countryId,
                'name' => $countryName,
                'iso3' => strtoupper(substr($countryName, 0, 3)),
                'phonecode' => '0',
                'capital' => '',
                'currency' => '',
                'currency_symbol' => '$',
                'native' => $countryName,
                'region' => '',
                'created_at' => $now,
            ];
            $countryId++;
        }

        // Insert additional countries
        foreach ($additionalCountries as $countryName) {
            $countries[] = [
                'id' => $countryId,
                'name' => $countryName,
                'iso3' => strtoupper(substr($countryName, 0, 3)),
                'phonecode' => '0',
                'capital' => '',
                'currency' => '',
                'currency_symbol' => '$',
                'native' => $countryName,
                'region' => '',
                'created_at' => $now,
            ];
            $countryId++;
        }

        // Insert countries in chunks
        foreach (array_chunk($countries, 100) as $chunk) {
            DB::table('countries')->insert($chunk);
        }

        // Now insert states and cities
        $stateId = 1;
        $cityId = 1;
        $states = [];
        $cities = [];

        foreach ($worldData as $countryName => $data) {
            $country = DB::table('countries')->where('name', $countryName)->first();

            if ($country && isset($data['states'])) {
                foreach ($data['states'] as $stateName => $citiesArray) {
                    // Insert state
                    $states[] = [
                        'id' => $stateId,
                        'name' => $stateName,
                        'uf' => strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $stateName), 0, 2)),
                        'country_id' => $country->id,
                        'created_at' => $now,
                    ];

                    // Insert cities for this state
                    foreach ($citiesArray as $cityName) {
                        $cities[] = [
                            'id' => $cityId,
                            'state_id' => $stateId,
                            'uf' => strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $stateName), 0, 2)),
                            'name' => $cityName,
                            'created_at' => $now,
                        ];
                        $cityId++;
                    }

                    $stateId++;
                }
            }
        }

        // Add comprehensive states/cities for additional countries
        foreach ($additionalCountries as $countryName) {
            $country = DB::table('countries')->where('name', $countryName)->first();

            if ($country) {
                // Define states and cities for each additional country
                $countryData = [
                    "Switzerland" => [
                        "Zurich" => ["Zurich", "Winterthur", "Uster", "Dietikon"],
                        "Geneva" => ["Geneva", "Lancy", "Meyrin", "Carouge"],
                        "Basel" => ["Basel", "Allschwil", "Riehen", "Bettingen"],
                        "Bern" => ["Bern", "Biel", "Thun", "Köniz"]
                    ],
                    "Norway" => [
                        "Oslo" => ["Oslo", "Drammen", "Fredrikstad", "Moss"],
                        "Bergen" => ["Bergen", "Stavanger", "Sandnes", "Haugesund"],
                        "Trondheim" => ["Trondheim", "Ålesund", "Kristiansund", "Molde"],
                        "Tromsø" => ["Tromsø", "Bodø", "Narvik", "Harstad"]
                    ],
                    "Austria" => [
                        "Vienna" => ["Vienna", "Graz", "Linz", "Salzburg"],
                        "Tyrol" => ["Innsbruck", "Kufstein", "Schwaz", "Wörgl"],
                        "Styria" => ["Graz", "Leoben", "Kapfenberg", "Bruck an der Mur"],
                        "Carinthia" => ["Klagenfurt", "Villach", "Wolfsberg", "Spittal an der Drau"]
                    ],
                    "Belgium" => [
                        "Brussels" => ["Brussels", "Schaerbeek", "Anderlecht", "Molenbeek"],
                        "Flanders" => ["Antwerp", "Ghent", "Bruges", "Leuven"],
                        "Wallonia" => ["Liège", "Charleroi", "Namur", "Mons"],
                        "Limburg" => ["Hasselt", "Genk", "Tongeren", "Sint-Truiden"]
                    ],
                    "Denmark" => [
                        "Copenhagen" => ["Copenhagen", "Aarhus", "Odense", "Aalborg"],
                        "Zealand" => ["Roskilde", "Helsingør", "Hillerød", "Køge"],
                        "Jutland" => ["Aarhus", "Aalborg", "Esbjerg", "Randers"],
                        "Funen" => ["Odense", "Svendborg", "Nyborg", "Middelfart"]
                    ],
                    "Portugal" => [
                        "Lisbon" => ["Lisbon", "Sintra", "Cascais", "Amadora"],
                        "Porto" => ["Porto", "Vila Nova de Gaia", "Matosinhos", "Gondomar"],
                        "Coimbra" => ["Coimbra", "Aveiro", "Leiria", "Viseu"],
                        "Algarve" => ["Faro", "Portimão", "Lagos", "Albufeira"]
                    ],
                    "Sweden" => [
                        "Stockholm" => ["Stockholm", "Uppsala", "Västerås", "Örebro"],
                        "Gothenburg" => ["Gothenburg", "Malmö", "Linköping", "Helsingborg"],
                        "Uppsala" => ["Uppsala", "Västerås", "Eskilstuna", "Nyköping"],
                        "Skåne" => ["Malmö", "Helsingborg", "Lund", "Kristianstad"]
                    ],
                    "New Zealand" => [
                        "North Island" => ["Auckland", "Wellington", "Hamilton", "Tauranga"],
                        "South Island" => ["Christchurch", "Dunedin", "Nelson", "Invercargill"],
                        "Canterbury" => ["Christchurch", "Timaru", "Ashburton", "Rangiora"],
                        "Otago" => ["Dunedin", "Queenstown", "Oamaru", "Alexandra"]
                    ],
                    "Singapore" => [
                        "Singapore" => ["Singapore", "Jurong East", "Tampines", "Woodlands"]
                    ],
                    "Qatar" => [
                        "Doha" => ["Doha", "Al Rayyan", "Al Wakrah", "Al Khor"],
                        "Al Rayyan" => ["Al Rayyan", "Dukhan", "Al Shahaniya", "Umm Salal"],
                        "Al Wakrah" => ["Al Wakrah", "Mesaieed", "Al Khor", "Lusail"]
                    ],
                    "Chile" => [
                        "Santiago" => ["Santiago", "Valparaíso", "Concepción", "La Serena"],
                        "Valparaíso" => ["Valparaíso", "Viña del Mar", "Quilpué", "Villa Alemana"],
                        "Biobío" => ["Concepción", "Talcahuano", "Chillán", "Los Ángeles"],
                        "Antofagasta" => ["Antofagasta", "Calama", "Tocopilla", "Mejillones"]
                    ],
                    "Colombia" => [
                        "Bogotá" => ["Bogotá", "Soacha", "Chía", "Cajicá"],
                        "Antioquia" => ["Medellín", "Bello", "Itagüí", "Envigado"],
                        "Valle del Cauca" => ["Cali", "Palmira", "Buenaventura", "Tuluá"],
                        "Atlántico" => ["Barranquilla", "Soledad", "Malambo", "Puerto Colombia"]
                    ],
                    "Peru" => [
                        "Lima" => ["Lima", "Callao", "Ate", "San Juan de Lurigancho"],
                        "Arequipa" => ["Arequipa", "Cayma", "Cerro Colorado", "Yanahuara"],
                        "La Libertad" => ["Trujillo", "Chiclayo", "Piura", "Cajamarca"],
                        "Cusco" => ["Cusco", "Machu Picchu", "Ollantaytambo", "Pisac"]
                    ],
                    "Ecuador" => [
                        "Pichincha" => ["Quito", "Sangolquí", "Cayambe", "Machachi"],
                        "Guayas" => ["Guayaquil", "Durán", "Milagro", "Naranjal"],
                        "Azuay" => ["Cuenca", "Azogues", "Gualaceo", "Paute"],
                        "Manabí" => ["Manta", "Portoviejo", "Montecristi", "Jipijapa"]
                    ],
                    "Venezuela" => [
                        "Caracas" => ["Caracas", "Petare", "Baruta", "Chacao"],
                        "Zulia" => ["Maracaibo", "Cabimas", "Ciudad Ojeda", "San Francisco"],
                        "Valencia" => ["Valencia", "Naguanagua", "San Diego", "Los Guayos"],
                        "Miranda" => ["Los Teques", "Guatire", "Guarenas", "Santa Teresa"]
                    ],
                    "Panama" => [
                        "Panama City" => ["Panama City", "San Miguelito", "Tocumen", "Pacora"],
                        "Colón" => ["Colón", "Cristóbal", "Sabanitas", "Puerto Pilón"],
                        "Chiriquí" => ["David", "Boquete", "Volcán", "Puerto Armuelles"],
                        "Veraguas" => ["Santiago", "Atalaya", "La Mesa", "San Francisco"]
                    ],
                    "Turkey" => [
                        "Istanbul" => ["Istanbul", "Kadıköy", "Beşiktaş", "Şişli"],
                        "Ankara" => ["Ankara", "Çankaya", "Keçiören", "Mamak"],
                        "Izmir" => ["Izmir", "Konak", "Bornova", "Karşıyaka"],
                        "Bursa" => ["Bursa", "Osmangazi", "Nilüfer", "İnegöl"]
                    ],
                    "Thailand" => [
                        "Bangkok" => ["Bangkok", "Nonthaburi", "Pathum Thani", "Samut Prakan"],
                        "Chiang Mai" => ["Chiang Mai", "Lamphun", "Lampang", "Mae Hong Son"],
                        "Pattaya" => ["Pattaya", "Jomtien", "Naklua", "Bang Lamung"],
                        "Phuket" => ["Phuket", "Patong", "Kata", "Karon"]
                    ],
                    "Luxembourg" => [
                        "Luxembourg" => ["Luxembourg City", "Esch-sur-Alzette", "Differdange", "Dudelange"]
                    ],
                    "Uruguay" => [
                        "Montevideo" => ["Montevideo", "Salto", "Paysandú", "Las Piedras"],
                        "Canelones" => ["Canelones", "Santa Lucía", "Pando", "La Paz"]
                    ],
                    "South Korea" => [
                        "Seoul" => ["Seoul", "Busan", "Incheon", "Daegu"],
                        "Gyeonggi" => ["Suwon", "Goyang", "Yongin", "Seongnam"]
                    ],
                    "Romania" => [
                        "Bucharest" => ["Bucharest", "Cluj-Napoca", "Timișoara", "Iași"],
                        "Transylvania" => ["Cluj-Napoca", "Brașov", "Sibiu", "Târgu Mureș"]
                    ],
                    "Slovenia" => [
                        "Ljubljana" => ["Ljubljana", "Maribor", "Celje", "Kranj"]
                    ],
                    "Hong Kong" => [
                        "Hong Kong" => ["Hong Kong", "Kowloon", "New Territories", "Lantau Island"]
                    ],
                    "Netherlands" => [
                        "North Holland" => ["Amsterdam", "Haarlem", "Zaanstad", "Hilversum"],
                        "South Holland" => ["Rotterdam", "The Hague", "Leiden", "Dordrecht"]
                    ],
                    "Greece" => [
                        "Attica" => ["Athens", "Piraeus", "Peristeri", "Kallithea"],
                        "Central Macedonia" => ["Thessaloniki", "Kalamaria", "Evosmos", "Serres"]
                    ],
                    "Finland" => [
                        "Uusimaa" => ["Helsinki", "Espoo", "Vantaa", "Tampere"],
                        "Pirkanmaa" => ["Tampere", "Nokia", "Valkeakoski", "Kangasala"]
                    ],
                    "Latvia" => [
                        "Riga" => ["Riga", "Daugavpils", "Liepāja", "Jelgava"]
                    ],
                    "Morocco" => [
                        "Casablanca-Settat" => ["Casablanca", "Mohammedia", "Settat", "Benslimane"],
                        "Rabat-Salé-Kénitra" => ["Rabat", "Salé", "Kénitra", "Témara"]
                    ],
                    "Indonesia" => [
                        "Jakarta" => ["Jakarta", "Bekasi", "Depok", "Tangerang"],
                        "West Java" => ["Bandung", "Bogor", "Sukabumi", "Cirebon"]
                    ],
                    "South Africa" => [
                        "Gauteng" => ["Johannesburg", "Pretoria", "Soweto", "Benoni"],
                        "Western Cape" => ["Cape Town", "Stellenbosch", "Paarl", "Worcester"]
                    ],
                    "Israel" => [
                        "Tel Aviv" => ["Tel Aviv", "Ramat Gan", "Petah Tikva", "Holon"],
                        "Jerusalem" => ["Jerusalem", "Bethlehem", "Ramallah", "Hebron"]
                    ],
                    "Ukraine" => [
                        "Kyiv" => ["Kyiv", "Kharkiv", "Odesa", "Dnipro"],
                        "Lviv" => ["Lviv", "Ternopil", "Ivano-Frankivsk", "Lutsk"]
                    ],
                    "Paraguay" => [
                        "Asunción" => ["Asunción", "Ciudad del Este", "San Lorenzo", "Lambaré"],
                        "Central" => ["Fernando de la Mora", "Capiatá", "Limpio", "Mariano Roque Alonso"]
                    ],
                    "Hungary" => [
                        "Budapest" => ["Budapest", "Debrecen", "Szeged", "Miskolc"],
                        "Pest" => ["Érd", "Dunakeszi", "Szentendre", "Vác"]
                    ],
                    "Tunisia" => [
                        "Tunis" => ["Tunis", "Sfax", "Sousse", "Kairouan"],
                        "Ariana" => ["Ariana", "La Marsa", "Carthage", "Sidi Bou Said"]
                    ],
                    "Ireland" => [
                        "Dublin" => ["Dublin", "Cork", "Limerick", "Galway"],
                        "Leinster" => ["Dublin", "Kilkenny", "Wexford", "Waterford"]
                    ],
                    "Bulgaria" => [
                        "Sofia" => ["Sofia", "Plovdiv", "Varna", "Burgas"],
                        "Plovdiv" => ["Plovdiv", "Asenovgrad", "Karlovo", "Krichim"]
                    ],
                    "New Caledonia" => [
                        "Nouméa" => ["Nouméa", "Dumbéa", "Mont-Dore", "Païta"]
                    ],
                    "Malaysia" => [
                        "Kuala Lumpur" => ["Kuala Lumpur", "Petaling Jaya", "Shah Alam", "Subang Jaya"],
                        "Selangor" => ["Shah Alam", "Klang", "Ampang", "Kajang"]
                    ],
                    "Suriname" => [
                        "Paramaribo" => ["Paramaribo", "Lelydorp", "Nieuw Nickerie", "Moengo"]
                    ],
                    "Czech Republic" => [
                        "Prague" => ["Prague", "Brno", "Ostrava", "Plzeň"],
                        "Moravia" => ["Brno", "Olomouc", "Zlín", "Jihlava"]
                    ],
                    "Taiwan" => [
                        "Taipei" => ["Taipei", "New Taipei", "Taoyuan", "Taichung"],
                        "Kaohsiung" => ["Kaohsiung", "Tainan", "Chiayi", "Hsinchu"]
                    ],
                    "Kazakhstan" => [
                        "Almaty" => ["Almaty", "Nur-Sultan", "Shymkent", "Aktobe"],
                        "Nur-Sultan" => ["Nur-Sultan", "Karaganda", "Taraz", "Pavlodar"]
                    ],
                    "Martinique" => [
                        "Fort-de-France" => ["Fort-de-France", "Le Lamentin", "Sainte-Marie", "Le Robert"]
                    ],
                    "Nicaragua" => [
                        "Managua" => ["Managua", "León", "Masaya", "Matagalpa"],
                        "Granada" => ["Granada", "Jinotepe", "Rivas", "San Juan del Sur"]
                    ],
                    "Puerto Rico" => [
                        "San Juan" => ["San Juan", "Bayamón", "Carolina", "Ponce"],
                        "Bayamón" => ["Bayamón", "Caguas", "Guaynabo", "Toa Baja"]
                    ],
                    "French Guiana" => [
                        "Cayenne" => ["Cayenne", "Kourou", "Sinnamary", "Rémire-Montjoly"]
                    ]
                ];

                $countryStates = $countryData[$countryName] ?? [
                    "Main Region" => [$countryName . " City", "Central City", "Capital City"]
                ];

                foreach ($countryStates as $stateName => $citiesArray) {
                    $states[] = [
                        'id' => $stateId,
                        'name' => $stateName,
                        'uf' => strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $stateName), 0, 2)),
                        'country_id' => $country->id,
                        'created_at' => $now,
                    ];

                    foreach ($citiesArray as $cityName) {
                        $cities[] = [
                            'id' => $cityId,
                            'state_id' => $stateId,
                            'uf' => strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $stateName), 0, 2)),
                            'name' => $cityName,
                            'created_at' => $now,
                        ];
                        $cityId++;
                    }

                    $stateId++;
                }
            }
        }

        // Insert states in chunks
        foreach (array_chunk($states, 100) as $chunk) {
            DB::table('states')->insert($chunk);
        }

        // Insert cities in chunks
        foreach (array_chunk($cities, 500) as $chunk) {
            DB::table('cities')->insert($chunk);
        }

        $this->command->info('World Locations seeded successfully!');
        $this->command->info('Countries: ' . count($countries));
        $this->command->info('States: ' . count($states));
        $this->command->info('Cities: ' . count($cities));
    }
}
