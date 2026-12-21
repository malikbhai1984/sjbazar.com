<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class OlxCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            'Mobiles' => [
                'Mobile Phones', 'Accessories', 'Tablets', 'Smart Watches',
                'Landline Phones', 'Other Wearables', 'Mobile Numbers',
            ],
            'Vehicles' => [
                'Cars', 'Cars Accessories', 'Spare Parts', 'Car Care',
                'Rickshaw & Chingchi', 'Buses, Vans & Trucks', 'Tractors & Trailers',
                'Oil & Lubricants', 'Other Vehicles', 'Cars on Installments', 'Boats',
            ],
            'Property for Sale' => [
                'Land & Plots', 'Houses', 'Apartments & Flats',
                'Shops - Offices - Commercial Space', 'Portions & Floors',
            ],
            'Property for Rent' => [
                'Apartments & Flats', 'Houses', 'Shops - Offices - Commercial Space',
                'Portions & Floors', 'Rooms', 'Roommates & Paying Guests',
                'Vacation Rentals - Guest Houses', 'Land & Plots',
            ],
            'Electronics & Home Appliances' => [
                'Computers & Accessories', 'Laptops', 'Televisions & Accessories',
                'Games & Entertainment', 'Cameras & Accessories', 'Refrigerators & Freezers',
                'Kitchen Appliances', 'Video-Audios', 'Heaters & Geysers',
                'Generators, UPS & Power Solutions', 'AC & Coolers', 'Solar Appliances',
                'Washing Machines & Dryers', 'Tools & DIY Equipment',
                'Other Home Appliances', 'Microwaves & Ovens', 'Fans',
                'Sewing Machines', 'Irons & Steamers', 'Water Dispensers',
                'Vacuum Cleaners', 'Air Purifiers & Humidifiers',
            ],
            'Bikes' => [
                'Motorcycles', 'Bicycles', 'Scooters', 'Spare Parts',
                'Bikes Accessories', 'ATV & Quads', 'Bike Care',
            ],
            'Business, Industrial & Agriculture' => [
                'Other Business & Industry', 'Food & Restaurants', 'Medical & Pharma',
                'Trade & Industrial Machinery', 'Construction & Heavy Machinery',
                'Business for Sale', 'Agriculture',
            ],
            'Services' => [
                'Other Services', 'Tuitions & Academies', 'Car Rental',
                'Home & Office Repair', 'Domestic Help', 'Web Development',
                'Construction Services', 'Electronics & Computer Repair',
                'Event Services', 'Drivers & Taxi', 'Farm & Fresh Food',
                'Travel & Visa', 'Movers & Packers', 'Consultancy Services',
                'Video & Photography', 'Health & Beauty', 'Architecture & Interior Design',
                'Camera Installation', 'Renting Services', 'Catering & Restaurant',
                'Car Services', 'Marriage Bureau', 'Tailor Services', 'Insurance Services',
            ],
            'Jobs' => [
                'Other Jobs', 'Online', 'Sales', 'Part Time', 'Restaurants & Hospitality',
                'Driver', 'Domestic Staff', 'Marketing', 'Education', 'Customer Service',
                'Medical', 'Delivery Riders', 'Accounting & Finance', 'Call Center',
                'Graphic Design', 'Manufacturing', 'IT & Networking', 'Security',
                'Hotels & Tourism', 'Clerical & Administration', 'Engineering',
                'Human Resources', 'Real Estate', 'Advertising & PR', 'Content Writing',
                'Internships', 'Architecture & Interior Design',
            ],
            'Animals' => [
                'Hens', 'Cats', 'Parrots', 'Pet Food & Accessories', 'Dogs',
                'Livestock', 'Pigeons', 'Fish', 'Rabbits', 'Finches',
                'Other Birds', 'Ducks', 'Fertile Eggs', 'Other Animals',
                'Peacocks', 'Doves', 'Horses',
            ],
            'Furniture & Home Decor' => [
                'Beds & Wardrobes', 'Sofa & Chairs', 'Other Household Items',
                'Tables & Dining', 'Office Furniture', 'Home Decoration',
                'Kitchen Essentials', 'Garden & Outdoor', 'Bathroom Accessories',
                'Painting & Mirrors', 'Home DIY & Renovations', 'Lighting',
                'Rugs & Carpets', 'Curtains & Blinds', 'Home Essentials',
                'School Furniture', 'Restaurant & Marquee Furniture',
            ],
            'Fashion & Beauty' => [
                'Clothes', 'Watches', 'Wedding', 'Skin & Hair', 'Footwear',
                'Jewellery', 'Fragrance', 'Bags', 'Fashion Accessories',
                'Makeup', 'Bath & Body', 'Other Fashion', 'DIY Jewellery',
            ],
            'Books, Sports & Hobbies' => [
                'Gym & Fitness', 'Sports Equipment', 'Books & Magazines',
                'Musical Instruments', 'Other Hobbies', 'Arts & Crafts',
                'Collectables', 'Camping & Hiking', 'Crafts & DIY Supplies', 'Calendars',
            ],
            'Kids' => [
                'Toys', 'Kids Vehicles', 'Baby Gear', 'Kids Accessories',
                'Swings & Slides', 'Bath & Diapers',
            ],
        ];

        $cities = [
            'Abbottabad', 'Abdul Hakim', 'Ahmadpur East', 'Ali Masjid', 'Alipur',
            'Arifwala', 'Astore', 'Attock', 'Awaran', 'Badin', 'Bagh', 'Bahawalnagar',
            'Bahawalpur', 'Balakot', 'Bannu', 'Barnala (Azad Kashmir)', 'Batagram',
            'Batkhela', 'Bhakkar', 'Bhalwal', 'Bhimber', 'Buner', 'Burewala', 'Chaghi',
            'Chakwal', 'Charsadda', 'Chichawatni', 'Chilas', 'Chiniot',
            'Chishtian Mandi', 'Chishtian Sharif', 'Chitral', 'Choa Saidan Shah',
            'Chunian', 'Dadu', 'Daharki', 'Daska', 'Daur', 'Depalpur',
            'Dera Ghazi Khan', 'Dera Ismail Khan', 'Dijkot', 'Dina', 'Dinga',
            'Dobian', 'Duniya Pur', 'Faisalabad', 'FATA', 'Fateh Jang', 'Gaarho',
            'Gaddani', 'Gadoon', 'Galyat', 'Gambat', 'Ghakhar', 'Ghanche', 'Gharo',
            'Ghizer', 'Ghotki', 'Gilgit', 'Gojra', 'Gujar Khan', 'Gujranwala',
            'Gujrat', 'Gwadar', 'Hafizabad', 'Hala', 'Hangu', 'Harappa', 'Haripur',
            'Haroonabad', 'Hasan Abdal', 'Hasilpur', 'Haveli Lakha', 'Hazro',
            'Hub Chowki', 'Hujra Shah Muqeem', 'Hunza', 'Hyderabad', 'Islamabad',
            'Jacobabad', 'Jahanian', 'Jalal Pur Jatta', 'Jampur', 'Jamshoro',
            'Jandola', 'Jatoi', 'Jauharabad', 'Jhang', 'Jhelum', 'Kabirwala',
            'Kaghan', 'Kahror Pakka', 'Kalat', 'Kamalia', 'Kamoke', 'Kandiaro',
            'Karachi', 'Karak', 'Kasur', 'Khairpur', 'Khanewal', 'Khanpur',
            'Khaplu', 'Kharian', 'Khipro', 'Khushab', 'Khuzdar', 'Kohat',
            'Kohistan', 'Kot Addu', 'Kotli', 'Kotri', 'Lahore', 'Laki Marwat',
            'Lala Musa', 'Landi Kotal', 'Larkana', 'Lasbela', 'Layyah',
            'Liaquatpur', 'Lodhran', 'Loralai', 'Lower Dir', 'Mailsi', 'Makran',
            'Malakand', 'Malal', 'Mandi Bahauddin', 'Mangla', 'Mansehra',
            'Mardan', 'Matiari', 'Matli', 'Mehrabpur', 'Mian Chunnu', 'Mianwali',
            'Mingaora', 'Miram Shah', 'Mirpur', 'Mirpur Khas', 'Mirpur Sakro',
            'Mitha Tiwana', 'Moro', 'Multan', 'Muridike', 'Murree', 'Muzaffarabad',
            'Muzaffargarh', 'Nankana Sahib', 'Naran', 'Narowal',
            'Nasar Ullah Khan Town', 'Nasirabad', 'Naushahro Feroze', 'Nawabshah',
            'Neelum', 'Nowshera', 'Okara', 'Pakpattan', 'Pallandri', 'Parachinar',
            'Pasrur', 'Pattoki', 'Peshawar', 'Pind Dadan Khan', 'Pindi Bhattian',
            'Pirmahal', 'Poonch', 'Qazi Ahmed', 'Quetta', 'Rahimyar Khan',
            'Raiwind', 'Rajana', 'Rajanpur', 'Ratodero', 'Ratwal', 'Rawalakot',
            'Rawalpindi', 'Renala Khurd', 'Rohri', 'Sadiqabad', 'Sahiwal',
            'Sakrand', 'Samundri', 'Sanghar', 'Sangla Hill', 'Sarai Alamgir',
            'Sargodha', 'Sehwan Sharif', 'Shabqadar', 'Shahdadpur', 'Shahkot',
            'Shahpur Chakar', 'Shakargarh', 'Shangla', 'Shehr Sultan',
            'Sheikhupura', 'Sher Garh', 'Shikarpur', 'Shorkot', 'Sialkot',
            'Sibi', 'Skardu', 'Sudhnoti', 'Sujawal', 'Sukkur', 'Swabi', 'Swat',
            'Talagang', 'Tando Adam', 'Tando Allahyar', 'Tando Bago',
            'Tando Muhammad Khan', 'Tank', 'Taxila', 'Tharparkar', 'Thatta',
            'Toba Tek Singh', 'Torkham', 'Turbat', 'Umerkot', 'Upper Dir',
            'Vehari', 'Wah', 'Wana', 'Wazirabad', 'Waziristan', 'Winder',
            'Yazman', 'Zhob',
        ];

        $now = now();
        $hasCatActive = Schema::hasColumn('categories', 'is_active');
        $hasCatSort = Schema::hasColumn('categories', 'sort_order');
        $hasCatParent = Schema::hasColumn('categories', 'parent_id');

        $sort = 1;
        foreach ($catalog as $parentName => $children) {
            $parentSlug = Str::slug($parentName);
            $parent = DB::table('categories')->where('slug', $parentSlug)->first();

            if (! $parent) {
                $row = ['name' => $parentName, 'slug' => $parentSlug, 'created_at' => $now, 'updated_at' => $now];
                if ($hasCatParent) { $row['parent_id'] = null; }
                if ($hasCatActive) { $row['is_active'] = true; }
                if ($hasCatSort) { $row['sort_order'] = $sort; }
                $parentId = DB::table('categories')->insertGetId($row);
            } else {
                $parentId = $parent->id;
            }

            $childSort = 1;
            foreach ($children as $childName) {
                $childSlug = Str::slug($parentName . '-' . $childName);
                if (! DB::table('categories')->where('slug', $childSlug)->exists()) {
                    $row = ['name' => $childName, 'slug' => $childSlug, 'created_at' => $now, 'updated_at' => $now];
                    if ($hasCatParent) { $row['parent_id'] = $parentId; }
                    if ($hasCatActive) { $row['is_active'] = true; }
                    if ($hasCatSort) { $row['sort_order'] = $childSort; }
                    DB::table('categories')->insert($row);
                }
                $childSort++;
            }
            $sort++;
        }

        $hasCityActive = Schema::hasColumn('cities', 'is_active');
        $hasCitySort = Schema::hasColumn('cities', 'sort_order');
        $popular = ['Lahore', 'Karachi', 'Islamabad', 'Rawalpindi', 'Faisalabad'];

        $citySort = 1;
        foreach (array_values(array_unique($cities)) as $cityName) {
            $slug = Str::slug($cityName);
            if (! DB::table('cities')->where('slug', $slug)->exists()) {
                $row = ['name' => $cityName, 'slug' => $slug, 'created_at' => $now, 'updated_at' => $now];
                if ($hasCityActive) { $row['is_active'] = true; }
                if ($hasCitySort) { $row['sort_order'] = in_array($cityName, $popular, true) ? 0 : $citySort; }
                DB::table('cities')->insert($row);
            }
            $citySort++;
        }
    }
}
