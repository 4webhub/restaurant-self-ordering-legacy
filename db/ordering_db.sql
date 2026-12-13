-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 13, 2026 at 03:58 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ordering_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password_hash`, `created_at`) VALUES
(1, 'admin', '$2y$10$LZL7BdY09EGkdLiGjqvfKOy5p/FEjw2Gp7BwV7cE8htZ43Td54ZUy', '2025-10-16 15:43:13');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Breakfast', NULL, '2025-08-30 12:47:24'),
(2, 'Burgers', NULL, '2025-08-30 12:47:24'),
(3, 'Sandwiches', NULL, '2025-08-30 12:47:24'),
(4, 'Soup & Sides', NULL, '2025-08-30 12:47:24'),
(5, 'Salads', NULL, '2025-08-30 12:47:24'),
(6, 'Sauces', NULL, '2025-08-30 12:47:24'),
(7, 'Juices', NULL, '2025-08-30 12:47:24'),
(8, 'Soft drinks', NULL, '2025-08-30 12:47:24'),
(9, 'Water', NULL, '2025-08-30 12:47:24'),
(10, 'Beer', NULL, '2025-08-30 12:47:24'),
(11, 'Wine', NULL, '2025-08-30 12:47:24'),
(12, 'Coffee', NULL, '2025-08-30 12:47:24'),
(13, 'Desserts', NULL, '2025-08-30 12:47:24'),
(14, 'Daily Deals', NULL, '2025-08-30 12:47:24'),
(15, 'Add Your Favorite Extras', NULL, '2025-08-30 12:47:24'),
(16, 'Brunch', NULL, '2025-08-30 12:47:24'),
(17, 'Kids Menu', NULL, '2025-08-30 12:47:24');

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id` int(10) UNSIGNED NOT NULL,
  `category` varchar(100) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(8,2) NOT NULL,
  `img` varchar(512) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `table_number` int(11) DEFAULT NULL,
  `total` decimal(8,2) NOT NULL,
  `tip` decimal(8,2) NOT NULL DEFAULT 0.00,
  `payment_method` enum('card','cash') DEFAULT 'cash',
  `status` enum('pending','paid','processed','cancelled') DEFAULT 'pending',
  `stripe_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `table_number`, `total`, `tip`, `payment_method`, `status`, `stripe_id`, `created_at`, `updated_at`) VALUES
(288, 1, 27.50, 2.75, 'cash', 'paid', NULL, '2025-10-01 11:14:50', '2025-10-01 11:15:00'),
(289, 1, 21.00, 2.10, 'card', 'paid', 'cs_test_b1jGnpILYFkR6Wt4kUH66h3VNonqJvoHG66ZCxnyNqwg5teXIiHuGkmEId', '2025-10-01 11:24:47', '2025-10-01 11:26:41'),
(290, 1, 12.75, 1.28, 'card', 'paid', 'cs_test_b1jGnpILYFkR6Wt4kUH66h3VNonqJvoHG66ZCxnyNqwg5teXIiHuGkmEId', '2025-10-01 11:24:56', '2025-10-01 11:26:41'),
(291, 1, 25.00, 2.50, 'card', 'paid', 'cs_test_b1jGnpILYFkR6Wt4kUH66h3VNonqJvoHG66ZCxnyNqwg5teXIiHuGkmEId', '2025-10-01 11:25:27', '2025-10-01 11:26:41'),
(292, 2, 34.25, 3.43, 'cash', 'paid', NULL, '2025-10-01 12:36:06', '2025-10-01 12:36:14'),
(293, 44, 51.75, 2.59, 'card', 'paid', 'cs_test_b0lykgV48oNcX7a913jfACjlQliPh1EixXZDkn8qHiRYiif0CD4R6E34id', '2026-12-13 12:46:22', '2026-12-13 12:47:34');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` decimal(8,2) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `department` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `name`, `price`, `quantity`, `department`) VALUES
(468, 288, 110, 'English Grill', 10.75, 2, NULL),
(469, 288, 65, 'Latte', 3.00, 2, NULL),
(470, 289, 113, 'Salmon & Avocado toast with poached eggs', 10.50, 2, NULL),
(471, 290, 16, 'Falafel Burger', 12.75, 1, NULL),
(472, 291, 95, 'Marquês De Borba Branco Bottle', 25.00, 1, NULL),
(473, 292, 121, 'Gluten Free Kids Crispy Chicken Strips', 7.50, 1, NULL),
(474, 292, 120, 'Kids Fish and Chips', 6.50, 1, NULL),
(475, 292, 27, 'Cardini', 9.75, 1, NULL),
(476, 292, 113, 'Salmon & Avocado toast with poached eggs', 10.50, 1, NULL),
(477, 293, 16, 'Falafel Burger', 12.75, 1, NULL),
(478, 293, 15, 'Grilled Chicken Breast Burger', 12.00, 1, NULL),
(479, 293, 3, '100% Lean Beef Burger', 12.00, 1, NULL),
(480, 293, 18, 'Monchique', 15.00, 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(8,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `description`, `price`, `image`, `created_at`) VALUES
(1, 1, 'English Grill', '2 slices of bacon, 1 sausage, grilled tomato, mushrooms, baked beans, 1 fried egg, 1 buttered toast, and 1 hash brown.', 10.75, 'images/eng.jpg', '2025-09-07 17:49:01'),
(2, 1, '2 x Plain Pancakes with 2 x bacon maple syrup', '2 x Plain served with 2x bacon + maple syrup', 9.50, 'images/10.jpg', '2025-09-07 17:49:01'),
(3, 2, '100% Lean Beef Burger', '100% Lean Beef Burger – with lettuce, tomato & fried onion, served with chips + Add your favourite extras!', 12.00, 'images/1.jpg', '2025-09-07 17:49:01'),
(4, 3, 'Billy', 'Goat’s cheese, rocket, honey & walnuts.', 7.75, 'images/noimage.jpg', '2025-09-07 17:49:01'),
(5, 4, 'Vegetable Soup', 'TOMIK Recipe Vegetable Soup - a fresh, hearty,and comforting choice.', 5.00, 'images/vegieSoup.jpg', '2025-09-07 17:49:01'),
(6, 5, 'Caesar Salad + Chicken', 'Crispy bacon, grilled chicken, boiled egg, lettuce, croutons, Parmesan cheese, and homemade Caesar dressing with Chicken.', 15.50, 'images/caesar2.jpg', '2025-09-07 17:49:01'),
(7, 6, 'Garlic Sauce', 'Homemade garlic', 1.50, 'images/noimage.jpg', '2025-09-07 17:49:01'),
(8, 7, 'Orange Juice', 'Freshly squeezed orange juice 350ml', 3.50, 'images/juices.jpg', '2025-09-07 17:49:01'),
(9, 8, 'Coca Cola', 'Soft drinks: Coca-Cola served with ice and slice of lemon.', 2.15, 'images/softdrinks.jpg', '2025-09-07 17:49:01'),
(10, 9, 'Mineral Water', 'Sparkling natural mineral water Castelo 20cl', 1.50, 'images/castello-20cl.jpg', '2025-09-07 17:49:01'),
(11, 10, 'Caneca', 'Super Bock Fresh draft beer 500ml', 3.00, 'images/sbock.jpg', '2025-09-07 17:49:01'),
(12, 11, 'Red Wine', 'Red Wine Glass', 6.00, 'images/tinto.jpg', '2025-09-07 17:49:01'),
(13, 12, 'Cappuccino', 'Double shot of espresso, combined with hot steamed milk and finally finished with a layer of foam and chocolate Sprinkles', 4.10, 'images/cappuccino.jpg', '2025-09-07 17:49:01'),
(14, 13, 'Chocolate Cake Gluten Free', 'TOMIK recipe The Most Amazing Homemade Gluten free Chocolate Cake is full of moist, chocolate perfection.', 7.50, 'images/gfChocolate.jpg', '2025-09-07 17:49:01'),
(15, 2, 'Grilled Chicken Breast Burger', 'TOMIK Chicken Breast Burger – with lettuce, tomato & onion, served with chips + Add your favourite extras!', 12.00, 'images/breast.jpg', '2025-09-07 17:49:01'),
(16, 2, 'Falafel Burger', 'TOMIK Homemade Falafel Burger – with lettuce, tomato & fried onion, served with chips + Add your favourite extras!', 12.75, 'images/falafel.jpg', '2025-09-07 17:49:01'),
(17, 2, 'Bom Dia', '100% lean beef, bacon, onion & fried egg, served with chips + Add your favourite extras!', 15.00, 'images/bomdia.jpg', '2025-09-07 17:49:01'),
(18, 2, 'Monchique', '100% lean beef, chourizo, onion, lettuce & tomato, served with chips + Add your favourite extras!', 15.00, 'images/monchique.jpg', '2025-09-07 17:49:01'),
(19, 2, 'Crispy Chicken Strips Burger', 'TOMIK Chicken Strips Burger – with lettuce, tomato & onion, served with chips + Add your favourite extras!', 11.70, 'images/stripsBurger.jpg', '2025-09-07 17:49:01'),
(20, 2, 'OMG Burger', ' Choose from: Beef, Grilled Chicken, Crispy Chicken, or Falafel with cheese, bacon, fried onion, tomato, beetroot, pineapple, lettuce, served with chips.', 18.50, 'images/omg.jpg', '2025-09-07 17:49:01'),
(21, 2, 'Bean Burger', ' TOMIK Bean Burger – with lettuce, tomato & onion, with spicy Mexican bean salsa, served with chips.', 12.75, 'images/bean.jpg', '2025-09-07 17:49:01'),
(22, 1, '2 x Plain Pancakes fruits + yoghurt & nuts', '2 x Plain served with fruits + yoghurt & nuts', 9.50, 'images/10.jpg', '2025-09-07 17:49:01'),
(23, 1, '2 x Gluten Free served with 2 x bacon + maple syrup', '2 x Gluten Free served with 2 x bacon + maple syrup', 11.50, 'images/10.jpg', '2025-09-07 17:49:01'),
(24, 1, '2 x Gluten Free with fruits + yoghurt & nuts', '2 x Gluten Free Pancakes served with fruits + yoghurt & nuts', 9.50, 'images/10.jpg', '2025-09-07 17:49:01'),
(25, 3, 'Atomik', 'Grilled chicken breast, brie cheese, rocket, tomato & sweet chili sauce.', 8.75, 'images/noimage.jpg', '2025-09-07 17:49:01'),
(26, 3, 'BLT', 'Crispy bacon, lettuce, tomato & mayonnaise.', 7.50, 'images/noimage.jpg', '2025-09-07 17:49:01'),
(27, 3, 'Cardini', 'Grilled chicken breast, bacon, boiled egg, parmesan cheese, lettuce & homemade Caesar sauce', 9.75, 'images/cardini.jpg', '2025-09-07 17:49:01'),
(28, 3, 'Salmon & Avocado toast', 'Ciabatta Multigrain + Cream Cheese + Avocado + Smoked Salmon', 8.50, 'images/salmonAvo.jpg', '2025-09-07 17:49:01'),
(29, 5, 'TOMIK Premium Steak Salad', 'Juicy steak, fresh vegetables, beets, onions, and cheese with a honey & garlic balsamic dressing.', 23.50, 'images/steakSalad.jpg', '2025-09-07 17:49:01'),
(30, 5, 'TOMIK Grilled Beef Salad', 'Fillet steak, mixed leaves, mint, coriander, cucumber, tomato, red onions, peanuts, and a spicy dressing.', 15.00, 'images/beefSalad.jpg', '2025-09-07 17:49:01'),
(31, 5, 'Greek Salad', 'Feta cheese, olives, cucumber, peppers, red onions, oregano, tomato, and balsamic dressing.', 12.00, 'images/greek.jpg', '2025-09-07 17:49:01'),
(32, 5, 'Raw Energy Salad', 'Homemade hummus, carrot, beetroot, tomato, spring onion, mixed nuts, and balsamic dressing.', 12.50, 'images/raw.jpg', '2025-09-07 17:49:01'),
(33, 5, 'The Goat Cheese Salad', 'Grilled goat cheese, sun-dried tomatoes, carrot, tomato, spring onions, mixed leaves, mixed nuts, and balsamic dressing.', 12.50, 'images/thegoat.jpg', '2025-09-07 17:49:01'),
(34, 5, 'Thai Noodle Salad', 'Noodles, rocket, tomato, spring onion, coriander, and sesame Thai dressing.', 9.00, 'images/thai.jpg', '2025-09-07 17:49:01'),
(35, 5, 'Gluten Free Thai Noodle Salad', 'Gluten Free Noodles, rocket, tomato, spring onion, coriander, and sesame Thai dressing.', 10.00, 'images/thai.jpg', '2025-09-07 17:49:01'),
(36, 5, 'Thai Noodle Salad + Prawns', 'Crispy bacon, grilled chicken, boiled egg, lettuce, croutons, Parmesan cheese, and homemade Caesar dressing + Prawns', 15.50, 'images/thai.jpg', '2025-09-07 17:49:01'),
(37, 5, 'Caesar Salad + Avocado', 'Crispy bacon, boiled egg, lettuce, croutons, Parmesan cheese, and homemade Caesar dressing + Avocado', 14.00, 'images/caesar2.jpg', '2025-09-07 17:49:01'),
(38, 5, 'Raw Energy Salad + Avocado', 'Homemade hummus, carrot, beetroot, tomato, spring onion, mixed nuts, and balsamic dressing + Avocado', 14.50, 'images/raw.jpg', '2025-09-07 17:49:01'),
(39, 5, 'The Goat Cheese Salad + Avocado', 'Grilled goat cheese, sun-dried tomatoes, carrot, tomato, spring onions, mixed leaves, mixed nuts, and balsamic dressing + Avocado', 14.50, 'images/thegoat.jpg', '2025-09-07 17:49:01'),
(40, 5, 'Gluten Free Thai Noodle Salad + Prawns', 'Gluten Free Noodles, rocket, tomato, spring onion, coriander, and sesame Thai dressing + Prawns', 16.50, 'images/thai.jpg', '2025-09-07 17:49:01'),
(41, 5, 'Raw Energy Salad + Homemade Falafel', 'Homemade hummus, carrot, beetroot, tomato, spring onion, mixed nuts, and balsamic dressing + Homemade Falafel', 18.50, 'images/raw.jpg', '2025-09-07 17:49:01'),
(42, 5, 'The Goat Cheese Salad + Homemade Falafel', 'Grilled goat cheese, sun-dried tomatoes, carrot, tomato, spring onions, mixed leaves, mixed nuts, and balsamic dressing + Homemade Falafel', 18.50, 'images/thegoat.jpg', '2025-09-07 17:49:01'),
(43, 6, 'Hot Chilli Sauce', 'Homemade TOMIK sauce', 1.50, 'images/noimage.jpg', '2025-09-07 17:49:01'),
(44, 6, 'Chilli Sauce', 'Homemade sauce', 1.50, 'images/noimage.jpg', '2025-09-07 17:49:01'),
(45, 6, 'Caesar Sauce', 'Homemade Caesar sauce', 1.50, 'images/noimage.jpg', '2025-09-07 17:49:01'),
(46, 6, 'TOMIK Sauce', 'Homemade TOMIK sauce', 1.50, 'images/noimage.jpg', '2025-09-07 17:49:01'),
(47, 6, 'Tartare Sauce', 'Homemade TOMIK sauce', 1.50, 'images/noimage.jpg', '2025-09-07 17:49:01'),
(48, 7, 'Apple Juice', 'Freshly squeezed apple juice 350ml', 3.00, 'images/juices.jpg', '2025-09-07 17:49:01'),
(49, 7, 'TOMIK TOMIK', 'Freshly squeezed lime + apple + pineapple + cucumber + spinach juice 440ml', 6.50, 'images/juices.jpg', '2025-09-07 17:49:01'),
(50, 7, 'Daily Detox', 'Freshly squeezed carrot + apple + ginger + beetroot juice 440ml', 5.50, 'images/juices.jpg', '2025-09-07 17:49:01'),
(51, 7, 'Base Juice', 'Freshly squeezed orange + apple + ginger juice 350ml', 4.50, 'images/juices.jpg', '2025-09-07 17:49:01'),
(52, 8, 'Coca Cola Zero', 'Soft drinks: Coca-Cola Zero served with ice and slice of lemon.', 2.15, 'images/softdrinks.jpg', '2025-09-07 17:49:01'),
(53, 8, 'Fanta Orange', 'Soft drinks: Fanta served with ice.', 2.15, 'images/softdrinks.jpg', '2025-09-07 17:49:01'),
(54, 8, '7UP', 'Soft drinks: 7UP served with ice and slice of lemon.', 2.15, 'images/softdrinks.jpg', '2025-09-07 17:49:01'),
(55, 8, 'Sprite', 'Soft drinks: Sprite served with ice and slice of lemon.', 2.15, 'images/softdrinks.jpg', '2025-09-07 17:49:01'),
(56, 4, 'Chicken Noodle Soup', 'Hearty Chicken NoodleSoup made with chicken, fresh vegetables,and noodles.', 5.00, 'images/chickenNoodle.jpg', '2025-09-07 18:41:11'),
(57, 9, 'Castello 750ml', 'Sparkling natural mineral water Castelo 750ml', 3.30, 'images/castelo750ml.jpg', '2025-09-07 18:57:23'),
(58, 9, 'Vitalis 50cl', 'Vitalis is a natural mineral water without gas 50cl', 1.40, 'images/vitalis50cl.jpg', '2025-09-07 20:34:39'),
(59, 9, 'Vitalis 1,5L', 'Vitalis is a natural mineral water without gas 1,5L', 2.20, 'images/vitalis15L.jpg', '2025-09-07 20:35:47'),
(60, 10, 'Imperial', 'Super Bock Fresh draft beer 200ml', 2.00, 'images/imperial.jpg', '2025-09-07 20:50:06'),
(61, 11, 'White Wine', 'Dry White Wine Glass', 3.00, 'images/branco.jpg', '2025-09-07 20:57:52'),
(62, 11, 'Rose Wine', 'Rose Wine Glass', 3.00, 'images/rose.jpg', '2025-09-07 21:01:31'),
(63, 12, 'Espresso', 'Single shot of espresso', 1.60, 'images/espresso.jpg', '2025-09-07 21:10:40'),
(64, 12, 'Flat White', 'Single shot of espresso, combined with hot steamed milk', 2.60, 'images/flatwhite.jpg', '2025-09-07 21:16:33'),
(65, 12, 'Latte', 'Italian origin made with single shot espresso and steamed milk served in a glass', 3.00, 'images/latte.jpg', '2025-09-07 21:22:34'),
(66, 13, 'Brownies', 'The Most Amazing Homemade Brownies served with ice cream. This is the brownies you’ve been dreaming of !', 5.50, 'images/brownies.jpg', '2025-09-07 21:33:25'),
(67, 13, 'Cookies', 'TOMIK recipe Homemade Chocolate Chip Cookies', 3.00, 'images/cookies.jpg', '2025-09-07 21:40:19'),
(68, 13, 'Carrot cake ( Homemade )', 'TOMIK recipe Homemade Carrot Cake is the best Carrot Cake you’ll ever eat! Made with an abundance of fresh carrots, sweet spices and a rich cream cheese frosting.', 5.50, 'images/carrotCake.jpg', '2025-09-07 21:46:03'),
(69, 4, 'Fish & Chips', 'TOMIK Recipe - Homemade beer-battered fish & chips, served with homemade tartar sauce. Crispy, golden, and full of flavor!', 12.50, 'images/fishchips.jpg', '2025-09-08 10:34:14'),
(70, 4, 'Gluten Free Fish & Chips', 'TOMIK Recipe – Homemade beer-battered Gluten free fish & chips, served with homemade tartar sauce. Crispy, golden, and full of flavor!', 13.50, 'images/fishchips.jpg', '2025-09-08 10:36:45'),
(71, 4, 'Chicken Strips', 'TOMIK Original Recipe – Famous Crispy Chicken Strips, served with TOMIK sauce & chips. Crunchy, juicy, and full of flavor!', 12.50, 'images/strips.jpg', '2025-09-08 10:42:55'),
(72, 4, 'Gluten Free Chicken Strips', 'TOMIK Original Recipe – Famous Gluten Free Crispy Chicken Strips, served with TOMIK sauce & chips. Crunchy, juicy, and full of flavor!', 13.50, 'images/strips.jpg', '2025-09-08 10:46:56'),
(73, 4, 'Marinated Prawns', 'TOMIK Recipe Wild Tiger Prawns - in sweet & spicy sauce, served with freshly baked bread or crinkle-cut chips', 23.00, 'images/marinated.jpg', '2025-09-08 11:24:31'),
(74, 4, 'Garlic Prawns', 'TOMIK Recipe Garlic Prawns, served with freshly baked bread. Succulent, flavorful, and perfect for sharing!', 15.50, 'images/garlic.jpg', '2025-09-08 11:29:46'),
(75, 4, 'Quesadilla', 'Spicy Mexican bean salsa, peppers, spring onions, and cheese in a toasted wrap.', 10.00, 'images/quesadilla.jpg', '2025-09-08 11:39:15'),
(76, 4, 'Chicken Quesadilla', 'Spicy Mexican bean salsa, peppers, spring onions, and cheese in a toasted wrap with chicken', 13.50, 'images/quesadilla.jpg', '2025-09-08 11:43:03'),
(77, 4, 'Stir Fry Plain', 'Noodle stir-fry with honey and soy sauce, onions, garlic, mushrooms, carrots, peppers, fresh chili, spring onions, and sesame seeds', 10.00, 'images/stirfry.jpg', '2025-09-08 13:33:07'),
(78, 4, 'Stir Fry Gluten Free', 'Gluten Free Noodle stir-fry with honey and soy sauce, onions, garlic, mushrooms, carrots, peppers, fresh chili, spring onions, and sesame seeds.', 11.00, 'images/stirfry.jpg', '2025-09-08 13:43:52'),
(79, 4, 'Plain Stir Fry Chicken', 'Noodle stir-fry with honey and soy sauce, onions, garlic, mushrooms, carrots, peppers, fresh chili, spring onions, and sesame seeds with Chicken.', 13.50, 'images/stirfry.jpg', '2025-09-08 13:45:41'),
(80, 4, 'Plain Stir Fry Prawns', 'Noodle stir-fry with honey and soy sauce, onions, garlic, mushrooms, carrots, peppers, fresh chili, spring onions, and sesame seeds with Prawns.', 16.50, 'images/stirfry.jpg', '2025-09-08 13:54:59'),
(81, 4, 'Gluten Free Stir Fry Chicken', 'Gluten Free Noodle stir-fry with honey and soy sauce, onions, garlic, mushrooms, carrots, peppers, fresh chili, spring onions, and sesame seeds with Chicken.', 14.50, 'images/stirfry.jpg', '2025-09-08 13:56:45'),
(82, 4, 'Gluten Free Stir Fry Prawns', 'Gluten Free Noodle stir-fry with honey and soy sauce, onions, garlic, mushrooms, carrots, peppers, fresh chili, spring onions, and sesame seeds with Prawns.', 17.50, 'images/stirfry.jpg', '2025-09-08 13:59:03'),
(83, 4, 'Potato wedges', 'Potato Wedges make for a great appetizer snack', 3.00, 'images/noimage.jpg', '2025-09-08 14:33:34'),
(84, 4, 'Loaded Potato wedges', 'Potato Wedges Loaded with bacon & cheese make for a great starter appetizer or snack', 8.50, 'images/loadedwedges.jpg', '2025-09-08 14:39:31'),
(85, 14, 'Monday Deal – Garlic Prawns', 'Every Monday 2 x Garlic Prawns + Bottle of natural green wine Campo da Vinha\r\n€39.00 (instead of €43.50)', 39.00, 'images/garlic.jpg', '2025-09-08 14:54:16'),
(86, 14, 'Tuesday Deal - Chicken Strips & White Wine', 'Every Tuesday 2 x Chicken Strips + Bottle of white wine Adega de Borba €36.00 (instead of €40.00)', 36.00, 'images/strips.jpg', '2025-09-08 15:03:48'),
(87, 14, 'Wednesday Deal - Quesadilla Fiesta & Wine', 'Every Wednesday 2 x Quesadilla with chicken + Bottle of red wine Adega de Borba €38.00 (instead of €42.00)', 38.00, 'images/quesadillaChicken_n.jpg', '2025-09-09 11:35:04'),
(88, 14, 'Thursday Deal - Stir Fry Lovers', 'Every Thursday 2 x Stir Fry Prawns + Bottle of natural green wine Campo da Vinha €41.00 (instead of €45.50)', 41.00, 'images/stirfryprawns.jpg', '2025-09-09 11:45:44'),
(89, 14, 'Friday Deal - Fish & Chips Special', 'Every Friday 2 x Fish & Chips + Bottle of natural green wine €34.00 (instead of €37.50)', 34.00, 'images/fishchips.jpg', '2025-09-09 12:38:24'),
(90, 14, 'Saturday Deal – Salad & Wine Option A', 'Every Saturday Option A: 2 x Grilled Beef Salad + Bottle of red wine Adega de Borba €41.00 (instead of €46.00)', 41.00, 'images/beefSalad.jpg', '2025-09-09 12:45:58'),
(91, 14, 'Saturday Deal – Salad & Wine Option B', 'Every Saturday Option B: 2 x Caesar Salad Chicken + Bottle of white wine Adega de Borba €41.00 (instead of €46.00)', 41.00, 'images/caesar2.jpg', '2025-09-09 12:50:01'),
(92, 11, 'Adega de Borba Bottle', 'Adega de Borba – Branco, Rosé or Tinto (Bottle). Please confirm with restaurant staff which wine you would like.', 15.00, 'images/adegadeborba.jpg', '2025-09-09 13:37:25'),
(93, 11, 'Ribafreixo Cashmere Rosé 2022 Bottle', 'Ribafreixo Cashmere Rosé 2022 – 86 pts Revista de Vinhos – A blend of lychees and ripe currants. Smooth on the palate, with exuberant freshness and mineral notes.', 35.00, 'images/cashmere-rose-2020.jpg', '2025-09-09 13:53:35'),
(94, 11, 'Marquês De Borba Tinto Bottle', 'Marquês De Borba Tinto Bottle: Aroma: Excellent aromatic concentration. Intense fruit, with notes of blackberries, cassis, and preserves. Soft tannins. Taste: Good balance between fruit, acidity, and tannins.', 25.00, 'images/marquesborbatinto.jpg', '2025-09-09 14:03:37'),
(95, 11, 'Marquês De Borba Branco Bottle', 'Marquês De Borba Branco ( Alentejano ) Light citrine color. On the nose, citrus notes with a slight mineral touch. Good structure, with well-marked and balanced acidity. Quality fruit and a long finish.', 25.00, 'images/marquesbranco.jpg', '2025-09-09 14:37:35'),
(96, 1, 'Omelette', 'Omelette with 2 x eggs with cheddar cheese & spinach served with 2 white slices of buttered toasts', 10.50, 'images/omelette.jpg', '2025-09-10 14:27:55'),
(97, 1, 'Fried Eggs with Chorizo', 'Fried 2 x eggs ( or scrumbled ) in olive oil with slices of chorizo served with buttered ciabatta ( white or seeded )', 10.00, 'images/chorizoeggs.jpg', '2025-09-10 14:31:58'),
(98, 1, 'Mediterranean Toast', 'Toasted ciabatta (white or seeded) topped with fresh tomato, avocado, feta cheese, and extra virgin olive oil. A light and healthy Spanish-style breakfast.', 9.50, 'images/mediterranian.jpg', '2025-09-10 18:01:34'),
(99, 1, 'Seasonal Fruit Salad', 'Seasonal Fruit Salad with Greek yogurt and nuts (Gluten-Free)', 8.50, 'images/fruitsalad.jpg', '2025-09-10 19:41:51'),
(100, 1, 'Toasted muesli', 'Toasted muesli with Greek yoghurt, honey & fruits.', 8.50, 'images/muesli.jpg', '2025-09-10 19:43:28'),
(101, 12, 'Affogato', 'Ice cream vanilla affogato ( drowned ) in a hot double espresso shot.', 6.75, 'images/affogato.jpg', '2025-09-12 11:45:16'),
(102, 12, 'Iced Coffee', 'Double espresso shot served over ice, with or without milk.', 4.80, 'images/iced.jpg', '2025-09-12 11:46:03'),
(103, 15, '+ Prawns (on the side)', 'Enhance your salad with a side of prawns.', 6.50, 'images/noimage.jpg', '2025-09-13 10:36:57'),
(104, 15, '+ Falafels (Homemade on the side)', 'Enhance your salad with a side of Falafels Homemade.', 6.00, 'images/noimage.jpg', '2025-09-13 10:40:45'),
(105, 15, '+ Avocado (on the side)', 'Enhance your salad with a side of Avocado.', 2.00, 'images/noimage.jpg', '2025-09-13 10:45:21'),
(106, 15, '+ Grilled Chicken (on the side)', 'Enhance your salad with a side of Grilled Chicken.', 3.50, 'images/noimage.jpg', '2025-09-13 10:45:21'),
(107, 15, '+ Tuna (on the side)', 'Enhance your salad with a side of Tuna.', 2.30, 'images/noimage.jpg', '2025-09-13 10:45:21'),
(108, 12, 'Coffee Deal for Two', 'Two Coffee Lattes + Tatiana’s Signature Chocolate Cake - €10.50 (was €12.50)', 10.50, 'images/cofeeandcake.jpg', '2025-09-16 12:40:40'),
(109, 13, 'Tatiana’s Signature Chocolate Cake', 'Tatiana’s Signature Chocolate Cake for Two', 6.50, 'images/cofeeandcake.jpg', '2025-09-16 12:47:35'),
(110, 16, 'English Grill', '2 slices of bacon, 1 sausage, grilled tomato, mushrooms, baked beans, 1 fried egg, 1 buttered toast, and 1 hash brown.', 10.75, 'images/eng.jpg', '2025-10-01 10:54:31'),
(111, 1, 'Vegetarian Grill', 'Sautéed spinach, tomato, mushrooms, beans,1 Fried egg, 1 buttered toast.', 9.00, 'images/veggrill.jpg', '2025-10-01 11:04:21'),
(112, 16, 'Vegetarian Grill', 'Sautéed spinach, tomato, mushrooms, beans,1 Fried egg, 1 buttered toast.', 9.00, 'images/veggrill.jpg', '2025-10-01 11:05:51'),
(113, 16, 'Salmon & Avocado toast with poached eggs', 'Multigrain toast topped with cream cheese, fresh avocado, smoked salmon, and two perfectly poached eggs', 10.50, 'images/salmon_avo_eggs_n.jpg', '2025-10-01 11:24:35'),
(114, 16, 'Fried Eggs with Chorizo', 'Fried 2 x eggs ( or scrumbled ) in olive oil with slices of chorizo served with buttered ciabatta ( white or seeded )', 10.00, 'images/chorizoeggs.jpg', '2025-10-01 11:29:20'),
(115, 16, 'Cheese and Spinach Omelette', 'Omelette with 2 x eggs with cheddar cheese & spinach served with 2 white slices of buttered toasts', 10.50, 'images/brunchOmelette.jpg', '2025-10-01 11:37:29'),
(116, 16, 'Cheese and Ham Omelette', 'Omelette with 2 x eggs with cheddar cheese & ham served with 2 white slices of buttered toasts', 10.50, 'images/brunchOmelette.jpg', '2025-10-01 11:40:10'),
(117, 1, 'Cheese and Spinach Omelette', 'Omelette with 2 x eggs with cheddar cheese & spinach served with 2 white slices of buttered toasts', 10.50, 'images/omelette.jpg', '2025-10-01 11:57:28'),
(118, 1, 'Cheese and Ham Omelette', 'Omelette with 2 x eggs with cheddar cheese & ham served with 2 white slices of buttered toasts', 10.50, 'images/omelette.jpg', '2025-10-01 12:06:16'),
(119, 17, 'Kids Crispy Chicken Strips', 'Crispy Chicken Strips for Kids (4 per portion), served with TOMIK sauce and chips. Crunchy, juicy, and full of flavor!', 6.50, 'images/strips.jpg', '2025-10-01 12:24:42'),
(120, 17, 'Kids Fish and Chips', 'Kids Fish and Chips (2 per portion), served with TOMIK sauce and chips. Juicy, and full of flavor!', 6.50, 'images/fishchips.jpg', '2025-10-01 12:27:57'),
(121, 17, 'Gluten Free Kids Crispy Chicken Strips', 'Gluten Free Crispy Chicken Strips for Kids (4 per portion), served with TOMIK sauce and chips. Crunchy, juicy, and full of flavor!', 7.50, 'images/strips.jpg', '2025-10-01 12:33:29'),
(122, 17, 'Gluten Free Kids Fish and Chips', 'Gluten Free Kids Fish and Chips (2 per portion), served with TOMIK sauce and chips. Juicy, and full of flavor!', 7.50, 'images/fishchips.jpg', '2025-10-01 12:34:47');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_orders_status` (`status`),
  ADD KEY `idx_orders_table` (`table_number`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=294;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=481;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=123;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
