-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 02, 2026 at 09:14 AM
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
-- Database: `contact_manager`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `user_id`, `name`, `email`, `phone`, `facebook`, `linkedin`, `twitter`, `website`, `created_at`, `updated_at`) VALUES
(1, 2, 'Roy Nolan', 'bmarquardt@example.org', '+1-862-785-9734', 'https://facebook.com/egutmann', 'https://linkedin.com/in/selmer.marquardt', 'https://twitter.com/jerrold35', 'https://www.durgan.com/aut-fugiat-ullam-ut-sit-totam-odio-et', '2026-05-02 00:13:34', '2026-05-02 00:13:34'),
(2, 2, 'Tina Jast', 'ajohnson@example.org', '906-348-6964', 'https://facebook.com/bnader', 'https://linkedin.com/in/koepp.michaela', 'https://twitter.com/kristian95', 'http://www.oconner.net/', '2026-05-02 00:13:34', '2026-05-02 00:13:34'),
(3, 2, 'Kelley Emard', 'brenda68@example.com', '832.692.5982', 'https://facebook.com/mike89', 'https://linkedin.com/in/emil.weissnat', 'https://twitter.com/amanda.pollich', 'http://www.labadie.com/animi-voluptatem-quasi-cupiditate-inventore-qui-error-facilis', '2026-05-02 00:13:34', '2026-05-02 00:13:34'),
(4, 2, 'Mr. Evan Bartell', 'blick.drake@example.com', '+1 (442) 327-9941', 'https://facebook.com/marvin.schaden', 'https://linkedin.com/in/rjacobson', 'https://twitter.com/reinger.angelita', 'http://www.jones.com/aut-rerum-dignissimos-sunt-non-earum-non-qui.html', '2026-05-02 00:13:34', '2026-05-02 00:13:34'),
(5, 2, 'Anya Heller', 'amy42@example.com', '+1.351.897.6488', 'https://facebook.com/curt.cronin', 'https://linkedin.com/in/lydia62', 'https://twitter.com/barrett.lind', 'http://www.swift.com/saepe-dolor-ut-numquam-quibusdam.html', '2026-05-02 00:13:34', '2026-05-02 00:13:34'),
(6, 3, 'Shannon Daniel', 'odell85@example.com', '+1.281.546.7522', 'https://facebook.com/hintz.omari', 'https://linkedin.com/in/delilah.gutkowski', 'https://twitter.com/vschmidt', 'http://rau.com/quae-exercitationem-veritatis-consequatur-qui-et-rerum', '2026-05-02 00:13:34', '2026-05-02 00:13:34'),
(7, 3, 'Mr. Brody Dickens', 'fisher.grant@example.net', '1-351-379-8675', 'https://facebook.com/vivianne63', 'https://linkedin.com/in/icummerata', 'https://twitter.com/gulgowski.seamus', 'http://www.kilback.com/impedit-nihil-voluptas-culpa-nostrum-aut-quibusdam-perspiciatis-quod', '2026-05-02 00:13:34', '2026-05-02 00:13:34'),
(8, 3, 'Lamont Schneider', 'clint39@example.com', '386-810-3419', 'https://facebook.com/margie16', 'https://linkedin.com/in/ritchie.vincenza', 'https://twitter.com/filomena.lakin', 'https://dicki.net/officiis-earum-molestias-dolore-culpa-tempora.html', '2026-05-02 00:13:34', '2026-05-02 00:13:34'),
(9, 3, 'Sanford Miller', 'qreynolds@example.org', '479-882-8123', 'https://facebook.com/nicolas.spinka', 'https://linkedin.com/in/uhyatt', 'https://twitter.com/njaskolski', 'http://www.purdy.info/nesciunt-illo-iusto-unde.html', '2026-05-02 00:13:34', '2026-05-02 00:13:34'),
(10, 3, 'Ceasar Zieme', 'gloria82@example.net', '+1-814-464-1058', 'https://facebook.com/angelina96', 'https://linkedin.com/in/orrin.dicki', 'https://twitter.com/scot.davis', 'http://www.lynch.com/', '2026-05-02 00:13:34', '2026-05-02 00:13:34'),
(11, 4, 'Yvette Heidenreich', 'roberbrunner@example.com', '972.697.1001', 'https://facebook.com/magnolia42', 'https://linkedin.com/in/jones.deshaun', 'https://twitter.com/wiza.carrie', 'http://www.stark.com/vel-cum-doloremque-saepe-veritatis', '2026-05-02 00:13:35', '2026-05-02 00:13:35'),
(12, 4, 'Eunice Nikolaus', 'keara.schamberger@example.org', '+1.435.494.4213', 'https://facebook.com/savanah33', 'https://linkedin.com/in/merl67', 'https://twitter.com/lambert.sawayn', 'https://www.bradtke.com/voluptas-nihil-earum-sit-provident', '2026-05-02 00:13:35', '2026-05-02 00:13:35'),
(13, 4, 'Mrs. Isabella Maggio', 'dicki.jakob@example.com', '1-828-982-5186', 'https://facebook.com/vivien.herzog', 'https://linkedin.com/in/michel40', 'https://twitter.com/emile55', 'https://www.funk.com/quia-quia-explicabo-voluptatem-cumque-consequatur', '2026-05-02 00:13:35', '2026-05-02 00:13:35'),
(14, 4, 'Jed Christiansen', 'torphy.michel@example.net', '+1 (682) 299-7552', 'https://facebook.com/stephanie50', 'https://linkedin.com/in/cassandra.satterfield', 'https://twitter.com/destiney56', 'https://www.pfeffer.com/et-excepturi-dicta-nostrum-est', '2026-05-02 00:13:35', '2026-05-02 00:13:35'),
(15, 4, 'Dr. Don Weber', 'ubechtelar@example.com', '1-802-364-1406', 'https://facebook.com/crystel72', 'https://linkedin.com/in/morissette.angela', 'https://twitter.com/zemlak.aisha', 'http://little.net/', '2026-05-02 00:13:35', '2026-05-02 00:13:35'),
(16, 5, 'Landen Hauck', 'dblanda@example.org', '+1.678.669.4820', 'https://facebook.com/eichmann.jordyn', 'https://linkedin.com/in/cruickshank.paris', 'https://twitter.com/dmaggio', 'http://www.ratke.org/ut-minus-quos-aliquid-repellat-ex-placeat', '2026-05-02 00:13:35', '2026-05-02 00:13:35'),
(17, 5, 'Nigel King', 'qcorkery@example.com', '+1 (854) 830-3476', 'https://facebook.com/ikerluke', 'https://linkedin.com/in/wschimmel', 'https://twitter.com/goreilly', 'http://weimann.com/maxime-unde-eveniet-facilis-aut', '2026-05-02 00:13:35', '2026-05-02 00:13:35'),
(18, 5, 'Catherine Bartell', 'ethan.jones@example.com', '+1-251-456-4563', 'https://facebook.com/raegan.muller', 'https://linkedin.com/in/zander.kuhn', 'https://twitter.com/christiansen.jaylan', 'http://www.berge.com/recusandae-odit-et-impedit-nihil-amet-sit', '2026-05-02 00:13:35', '2026-05-02 00:13:35'),
(19, 5, 'Marietta Swaniawski', 'abel90@example.com', '+1-605-566-9474', 'https://facebook.com/gerardo74', 'https://linkedin.com/in/reanna.christiansen', 'https://twitter.com/gkessler', 'https://volkman.com/ut-optio-minus-exercitationem-magni-inventore-dolorem.html', '2026-05-02 00:13:35', '2026-05-02 00:13:35'),
(20, 5, 'Edward O\'Kon', 'jackeline.kutch@example.org', '(972) 594-7362', 'https://facebook.com/ebert.steve', 'https://linkedin.com/in/torp.kendra', 'https://twitter.com/wstrosin', 'http://www.anderson.com/reiciendis-quisquam-sunt-voluptatem-et-illum-alias-modi.html', '2026-05-02 00:13:35', '2026-05-02 00:13:35'),
(21, 6, 'Miss Rae Mraz', 'ansel72@example.org', '+1-786-808-6066', 'https://facebook.com/dock.pollich', 'https://linkedin.com/in/berniece.nolan', 'https://twitter.com/annabelle.kuhic', 'http://www.marvin.com/', '2026-05-02 00:13:35', '2026-05-02 00:13:35'),
(22, 6, 'Hudson Treutel', 'chaley@example.com', '(864) 396-6712', 'https://facebook.com/elias.dibbert', 'https://linkedin.com/in/keyshawn92', 'https://twitter.com/rosalinda03', 'http://collier.com/', '2026-05-02 00:13:35', '2026-05-02 00:13:35'),
(23, 6, 'Mr. Matt Okuneva', 'johns.shayna@example.org', '878-422-2338', 'https://facebook.com/wbraun', 'https://linkedin.com/in/yleffler', 'https://twitter.com/tlangworth', 'https://murray.org/quos-quo-officiis-et-sunt.html', '2026-05-02 00:13:35', '2026-05-02 00:13:35'),
(24, 6, 'Ronaldo Shields', 'iolson@example.net', '(564) 441-6997', 'https://facebook.com/ymosciski', 'https://linkedin.com/in/fkling', 'https://twitter.com/kuphal.jacynthe', 'http://www.hessel.com/', '2026-05-02 00:13:36', '2026-05-02 00:13:36'),
(25, 6, 'Randall Nikolaus', 'ystehr@example.net', '(440) 744-3076', 'https://facebook.com/jovany.waelchi', 'https://linkedin.com/in/adams.grady', 'https://twitter.com/erika75', 'http://www.bednar.info/autem-accusamus-aliquid-odit', '2026-05-02 00:13:36', '2026-05-02 00:13:36'),
(26, 2, 'Prof. Destany Brown DVM', 'mathilde16@example.org', '1-909-665-3518', 'https://facebook.com/tomasa.smitham', 'https://linkedin.com/in/anastacio.zulauf', 'https://twitter.com/ngaylord', 'http://www.vandervort.com/in-tempora-ad-tempore-et-eveniet-odit-odio', '2026-05-02 00:14:49', '2026-05-02 00:14:49'),
(27, 2, 'Maeve Mosciski', 'jamal.turner@example.com', '+1-253-888-1088', 'https://facebook.com/mrempel', 'https://linkedin.com/in/zmorar', 'https://twitter.com/cbergstrom', 'https://nikolaus.com/eum-ut-omnis-tempore-magnam-earum-aut-consequuntur-molestias.html', '2026-05-02 00:14:49', '2026-05-02 00:14:49'),
(28, 2, 'Melyssa Lindgren', 'qwalter@example.net', '786.580.6674', 'https://facebook.com/rebeka.batz', 'https://linkedin.com/in/bridget13', 'https://twitter.com/mweber', 'http://www.hettinger.info/molestias-dicta-possimus-dolor-voluptate-quia-nesciunt-animi-et.html', '2026-05-02 00:14:49', '2026-05-02 00:14:49'),
(29, 2, 'Leland Rosenbaum Jr.', 'alvis83@example.com', '+1.435.293.5348', 'https://facebook.com/lenny.bauch', 'https://linkedin.com/in/pschiller', 'https://twitter.com/grant.talon', 'http://www.pouros.com/', '2026-05-02 00:14:50', '2026-05-02 00:14:50'),
(30, 2, 'Dorian Parisian', 'deckow.jarret@example.net', '+1-281-293-8951', 'https://facebook.com/mayra04', 'https://linkedin.com/in/grant.leslie', 'https://twitter.com/trantow.alexandria', 'http://cormier.net/aut-a-eum-accusantium-aliquam-eligendi', '2026-05-02 00:14:50', '2026-05-02 00:14:50'),
(31, 3, 'Thea Fay I', 'reilly.lavina@example.org', '534-518-2425', 'https://facebook.com/nikko.bayer', 'https://linkedin.com/in/haley.estel', 'https://twitter.com/mertz.fredrick', 'http://medhurst.com/dolorum-quisquam-et-aut-sint-qui-excepturi-error.html', '2026-05-02 00:14:50', '2026-05-02 00:14:50'),
(32, 3, 'Holly Kertzmann', 'tobin.christiansen@example.net', '469.688.5890', 'https://facebook.com/sammie16', 'https://linkedin.com/in/godfrey25', 'https://twitter.com/lockman.aletha', 'http://www.zemlak.com/ducimus-dolores-aut-minima-perferendis-est-vel-dolores-est', '2026-05-02 00:14:50', '2026-05-02 00:14:50'),
(33, 3, 'Prof. Russel Bernhard', 'kendrick.hayes@example.org', '+15803095057', 'https://facebook.com/jonas04', 'https://linkedin.com/in/gibson.christiana', 'https://twitter.com/unique.satterfield', 'http://www.altenwerth.org/alias-rem-illum-mollitia-explicabo-ut-autem.html', '2026-05-02 00:14:50', '2026-05-02 00:14:50'),
(34, 3, 'Adelbert Raynor', 'pouros.ernie@example.net', '(260) 735-1713', 'https://facebook.com/chesley37', 'https://linkedin.com/in/tatyana41', 'https://twitter.com/calista09', 'https://www.schuster.net/impedit-quae-quos-id-rerum-omnis-qui-sit-et', '2026-05-02 00:14:50', '2026-05-02 00:14:50'),
(35, 3, 'Dr. Shayne Lindgren', 'yesenia.dickinson@example.com', '276.830.5181', 'https://facebook.com/frances.mueller', 'https://linkedin.com/in/lorenzo83', 'https://twitter.com/clang', 'https://zemlak.biz/enim-dolor-fuga-consectetur-provident-asperiores-aliquam-necessitatibus.html', '2026-05-02 00:14:50', '2026-05-02 00:14:50'),
(36, 8, 'Morgan Gutkowski', 'leann48@example.org', '+1 (352) 439-4870', 'https://facebook.com/olabadie', 'https://linkedin.com/in/heaven.marquardt', 'https://twitter.com/brekke.cheyenne', 'https://kautzer.com/dolorum-velit-totam-id.html', '2026-05-02 00:14:50', '2026-05-02 00:14:50'),
(37, 8, 'Cornelius McCullough Sr.', 'ortiz.austin@example.com', '(517) 370-6019', 'https://facebook.com/lang.jody', 'https://linkedin.com/in/will.durgan', 'https://twitter.com/ciara33', 'http://www.zulauf.com/ea-dolores-voluptatibus-deleniti-odio', '2026-05-02 00:14:50', '2026-05-02 00:14:50'),
(38, 8, 'Margarita Bosco', 'bednar.alfonso@example.org', '+13205700040', 'https://facebook.com/raymundo02', 'https://linkedin.com/in/hermina.okuneva', 'https://twitter.com/marlin.erdman', 'https://stroman.com/perferendis-quaerat-aut-rerum-quasi-incidunt-consequatur-quod.html', '2026-05-02 00:14:50', '2026-05-02 00:14:50'),
(39, 8, 'Aiyana Jacobs', 'linnea.fahey@example.org', '762-504-3381', 'https://facebook.com/alarkin', 'https://linkedin.com/in/adams.sandra', 'https://twitter.com/iblanda', 'https://www.hill.info/eius-omnis-quaerat-consequatur-enim-laborum-nemo', '2026-05-02 00:14:50', '2026-05-02 00:14:50'),
(40, 8, 'Kendrick Jacobson III', 'rau.maribel@example.net', '+1.878.219.7466', 'https://facebook.com/henry24', 'https://linkedin.com/in/freeda45', 'https://twitter.com/wolff.isadore', 'http://www.emmerich.net/natus-velit-iste-quam-minus-dolore', '2026-05-02 00:14:50', '2026-05-02 00:14:50'),
(41, 9, 'Mr. Monserrate Legros', 'theo12@example.org', '(650) 516-0739', 'https://facebook.com/ygoyette', 'https://linkedin.com/in/graham.savannah', 'https://twitter.com/ophelia.simonis', 'http://reinger.com/impedit-incidunt-amet-inventore', '2026-05-02 00:14:50', '2026-05-02 00:14:50'),
(42, 9, 'Felipa Marquardt', 'jacobi.eliane@example.net', '1-931-951-7649', 'https://facebook.com/scormier', 'https://linkedin.com/in/dereck.weber', 'https://twitter.com/dolson', 'http://wunsch.com/eos-non-aut-nihil.html', '2026-05-02 00:14:50', '2026-05-02 00:14:50'),
(43, 9, 'Muriel Heathcote', 'madison73@example.net', '980-202-8064', 'https://facebook.com/kunze.jaden', 'https://linkedin.com/in/santiago.rice', 'https://twitter.com/mitchell.caden', 'http://www.carroll.com/tempora-ut-iste-quod-distinctio-nisi', '2026-05-02 00:14:50', '2026-05-02 00:14:50'),
(44, 9, 'Mrs. Hettie Pacocha DVM', 'bode.berta@example.org', '1-351-855-8611', 'https://facebook.com/sporer.victoria', 'https://linkedin.com/in/ernestina59', 'https://twitter.com/dicki.rhoda', 'http://keeling.biz/et-aut-esse-ratione-itaque', '2026-05-02 00:14:50', '2026-05-02 00:14:50'),
(45, 9, 'Fleta Kling', 'larue.farrell@example.com', '+1-503-298-7014', 'https://facebook.com/cfahey', 'https://linkedin.com/in/sstiedemann', 'https://twitter.com/hilbert32', 'http://altenwerth.com/impedit-reiciendis-inventore-tempore-rerum-quisquam-et-consequatur', '2026-05-02 00:14:50', '2026-05-02 00:14:50'),
(46, 10, 'Sandy Hartmann', 'chester62@example.org', '629.752.3386', 'https://facebook.com/lfeest', 'https://linkedin.com/in/melissa.gislason', 'https://twitter.com/manuel50', 'http://brekke.org/quo-dolores-et-delectus-qui-est', '2026-05-02 00:14:51', '2026-05-02 00:14:51'),
(47, 10, 'Dr. Nicholaus Gulgowski IV', 'mwehner@example.net', '352-805-6451', 'https://facebook.com/ritchie.katheryn', 'https://linkedin.com/in/gayle.okuneva', 'https://twitter.com/jlebsack', 'http://www.jerde.org/dolores-rerum-vel-eaque-sapiente-dolorum-ipsum-sunt-et.html', '2026-05-02 00:14:51', '2026-05-02 00:14:51'),
(48, 10, 'Prof. Rigoberto Hintz IV', 'patricia.stroman@example.net', '(325) 938-1917', 'https://facebook.com/gleuschke', 'https://linkedin.com/in/pkuhlman', 'https://twitter.com/wilfrid.schuster', 'http://gutkowski.biz/laboriosam-sequi-doloribus-aut-dicta.html', '2026-05-02 00:14:51', '2026-05-02 00:14:51'),
(49, 10, 'Devin Kuphal', 'rosanna97@example.org', '1-602-400-2300', 'https://facebook.com/ramona.sawayn', 'https://linkedin.com/in/myrtis86', 'https://twitter.com/kihn.wilmer', 'http://www.cassin.com/qui-commodi-deleniti-architecto-sit-est-qui-aut-earum.html', '2026-05-02 00:14:51', '2026-05-02 00:14:51'),
(50, 10, 'Greg Howell', 'cary.quigley@example.com', '253-687-1788', 'https://facebook.com/lubowitz.kristin', 'https://linkedin.com/in/ebechtelar', 'https://twitter.com/qhauck', 'http://www.williamson.info/', '2026-05-02 00:14:51', '2026-05-02 00:14:51'),
(51, 1, 'Akash Ahmed', 'akashahmed.soc@gmail.com', '01348635694', 'abcd.jjlkjl1223345', 'abcd.jjlkjl1223345', 'slkfjsalkfjlk124555', NULL, '2026-05-02 00:51:47', '2026-05-02 00:51:47');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_05_02_050545_add_role_to_users_table', 1),
(5, '2026_05_02_050812_create_contacts_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('kNmwR5Uy9gZj8KccPhYJyAc7nI70OYCIbEvMQMZp', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiRFpuWUtkaGhOb0NmU3NUZjc3YWJOR3lzZmZFZUlEZ3d0TU1GTlZWSyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTY6Imh0dHA6Ly9sb2NhbGhvc3QvbGFyYXZlbC9Db250YWN0LW1hbmFnZXIvcHVibGljL2NvbnRhY3RzIjtzOjU6InJvdXRlIjtzOjE0OiJjb250YWN0cy5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1777704708);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@gmail.com', '2026-05-02 00:13:33', '$2y$12$2oqIId3h.X1OxVEYeXgwfejG.UnKO5y.lAaAxlqKXD3t4JSdiWCwu', 'admin', 'qblE7yzDBR', '2026-05-02 00:13:33', '2026-05-02 00:50:12'),
(2, 'John Doe', 'john@example.com', '2026-05-02 00:13:33', '$2y$12$4YFWCtQuyzeMMS9.X0ORtuDLVR4TVPxnHxGdcZyrwUVBU2mJdj8oO', 'user', '1FvbjR4iT1', '2026-05-02 00:13:33', '2026-05-02 00:13:33'),
(3, 'Jane Smith', 'jane@example.com', '2026-05-02 00:13:33', '$2y$12$bmmEkt2PLLbyLmAlfFB.P.UtbRUGl29UpKM6AX0ODia1QQzlYcPy.', 'user', 'O3TyHAIhqf', '2026-05-02 00:13:33', '2026-05-02 00:13:33'),
(4, 'Orion Satterfield', 'pacocha.charity@example.net', '2026-05-02 00:13:34', '$2y$12$kpn.ppmmVXbzsD2LyZe/HOwOEF83sJxFUYHsiOMNnsHiQU41qrZJO', 'user', 'zqA3N7sMuP', '2026-05-02 00:13:34', '2026-05-02 00:13:34'),
(5, 'Reuben Torphy', 'bednar.timmothy@example.net', '2026-05-02 00:13:34', '$2y$12$kpn.ppmmVXbzsD2LyZe/HOwOEF83sJxFUYHsiOMNnsHiQU41qrZJO', 'user', 'o3QxntpDwd', '2026-05-02 00:13:34', '2026-05-02 00:13:34'),
(6, 'Hillary Mante', 'stark.rita@example.org', '2026-05-02 00:13:34', '$2y$12$kpn.ppmmVXbzsD2LyZe/HOwOEF83sJxFUYHsiOMNnsHiQU41qrZJO', 'user', 'rakDGEbFGy', '2026-05-02 00:13:34', '2026-05-02 00:13:34'),
(8, 'Florine Marvin', 'ritchie.laney@example.org', '2026-05-02 00:14:49', '$2y$12$sKDiJRbMwvhTBCN.IplMnOcTCUT8aQnq6oXDp8ESM0eZ6X42KPxMm', 'user', 'noXhA4z4ak', '2026-05-02 00:14:49', '2026-05-02 00:14:49'),
(9, 'Dawn Hills', 'colt.carroll@example.org', '2026-05-02 00:14:49', '$2y$12$sKDiJRbMwvhTBCN.IplMnOcTCUT8aQnq6oXDp8ESM0eZ6X42KPxMm', 'user', 'L3Ctz7OzTN', '2026-05-02 00:14:49', '2026-05-02 00:14:49'),
(10, 'Clifford Padberg', 'amaya12@example.org', '2026-05-02 00:14:49', '$2y$12$sKDiJRbMwvhTBCN.IplMnOcTCUT8aQnq6oXDp8ESM0eZ6X42KPxMm', 'user', 'bhhmw8wywr', '2026-05-02 00:14:49', '2026-05-02 00:14:49');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contacts_user_id_index` (`user_id`),
  ADD KEY `contacts_name_index` (`name`),
  ADD KEY `contacts_email_index` (`email`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_index` (`role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `contacts`
--
ALTER TABLE `contacts`
  ADD CONSTRAINT `contacts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
