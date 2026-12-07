-- Database project Mie Ayam dan Bakso Al Hasra (SQLite)
-- Login admin: admin@alhasra.com / admin12345
-- Cara pakai: sqlite3 database/database.sqlite < database/alhasra.sql
PRAGMA foreign_keys=OFF;
BEGIN TRANSACTION;
CREATE TABLE "artikels" ("id" integer primary key autoincrement not null, "judul" varchar not null, "slug" varchar not null, "ringkasan" text, "isi" text not null, "gambar" varchar, "status" varchar not null default 'terbit', "created_at" datetime, "updated_at" datetime);
INSERT INTO "artikels" VALUES(1,'Bakso Buatan Sendiri, Kenyal dan Segar','bakso-buatan-sendiri-kenyal-dan-segar','Setiap hari kami membuat bakso sendiri agar rasanya selalu segar.','Di Mie Ayam dan Bakso Al Hasra, semua bakso dibuat sendiri setiap hari.

Kami memilih bahan yang segar supaya tekstur bakso tetap kenyal dan rasanya gurih. Tersedia pilihan bakso keju, bakso urat, bakso mercon, dan bakso biasa.',NULL,'terbit','2026-12-07 00:00:00','2026-12-07 00:00:00');
INSERT INTO "artikels" VALUES(2,'Pilihan Menu Mie Ayam untuk Semua Selera','pilihan-menu-mie-ayam-untuk-semua-selera','Dari mie ayam biasa sampai mie ayam bakso gede, semuanya ada.','Selain bakso, kami menyajikan mie ayam dengan berbagai pilihan.

Mulai dari mie ayam biasa, mie ayam bakso, hingga mie ayam bakso gede isi keju, mercon, atau urat. Cocok dinikmati bersama es teh dingin.',NULL,'terbit','2026-12-07 00:00:00','2026-12-07 00:00:00');
INSERT INTO "artikels" VALUES(3,'Kunjungi Kami di Bojong Sari KM 24','kunjungi-kami-di-bojong-sari-km-24','Buka setiap hari pukul 08.00 sampai 17.00, makan di tempat.','Kedai kami berada di Bojong Sari, KM 24.

Kami buka pukul 08.00 sampai 17.00 dan melayani makan di tempat. Ikuti Instagram @yayasan_alhasra untuk info terbaru.',NULL,'terbit','2026-12-07 00:00:00','2026-12-07 00:00:00');
CREATE TABLE "galeris" ("id" integer primary key autoincrement not null, "judul" varchar not null, "keterangan" text, "gambar" varchar not null, "created_at" datetime, "updated_at" datetime);
INSERT INTO "galeris" VALUES(1,'Kedai Al Hasra','Suasana kedai kami.','kedai.jpg','2026-12-07 00:00:00','2026-12-07 00:00:00');
INSERT INTO "galeris" VALUES(2,'Bakso Keju','Bakso isi keju favorit pelanggan.','bakso-keju.jpg','2026-12-07 00:00:00','2026-12-07 00:00:00');
INSERT INTO "galeris" VALUES(3,'Mie Ayam Bakso','Mie ayam dengan tambahan bakso.','mie-ayam-bakso.jpg','2026-12-07 00:00:00','2026-12-07 00:00:00');
INSERT INTO "galeris" VALUES(4,'Es Teh','Es teh dingin penyegar.','es-teh.jpg','2026-12-07 00:00:00','2026-12-07 00:00:00');
CREATE TABLE "menus" ("id" integer primary key autoincrement not null, "nama" varchar not null, "kategori" varchar not null, "deskripsi" text, "harga" integer not null, "porsi" varchar, "gambar" varchar not null, "status" varchar not null default 'tersedia', "created_at" datetime, "updated_at" datetime);
INSERT INTO "menus" VALUES(1,'Bakso Keju','Bakso','Bakso dengan isian keju di dalamnya, disajikan dengan kuah hangat.',17000,'1 mangkok','bakso-keju.jpg','tersedia','2026-12-07 00:00:00','2026-12-07 00:00:00');
INSERT INTO "menus" VALUES(2,'Bakso Urat','Bakso','Bakso dengan tekstur urat yang kenyal, disajikan dengan kuah hangat.',17000,'1 mangkok','bakso-urat.jpg','tersedia','2026-12-07 00:00:00','2026-12-07 00:00:00');
INSERT INTO "menus" VALUES(3,'Bakso Mercon','Bakso','Bakso isi cabai untuk kamu yang suka pedas, disajikan dengan kuah hangat.',17000,'1 mangkok','bakso-mercon.jpg','tersedia','2026-12-07 00:00:00','2026-12-07 00:00:00');
INSERT INTO "menus" VALUES(4,'Bakso Biasa','Bakso','Bakso original dengan kuah hangat, pilihan paling terjangkau.',13000,'1 mangkok','bakso-biasa.jpg','tersedia','2026-12-07 00:00:00','2026-12-07 00:00:00');
INSERT INTO "menus" VALUES(5,'Mie Ayam','Mie Ayam','Mie dengan topping ayam berbumbu.',13000,'1 mangkok','mie-ayam.jpg','tersedia','2026-12-07 00:00:00','2026-12-07 00:00:00');
INSERT INTO "menus" VALUES(6,'Mie Ayam Bakso','Mie Ayam','Mie ayam dengan tambahan bakso.',15000,'1 mangkok','mie-ayam-bakso.jpg','tersedia','2026-12-07 00:00:00','2026-12-07 00:00:00');
INSERT INTO "menus" VALUES(7,'Mie Ayam Bakso Gede Keju','Mie Ayam','Mie ayam dengan bakso ukuran besar isi keju.',17000,'1 mangkok','mie-ayam-bakso-gede-keju.jpg','tersedia','2026-12-07 00:00:00','2026-12-07 00:00:00');
INSERT INTO "menus" VALUES(8,'Mie Ayam Bakso Gede Mercon','Mie Ayam','Mie ayam dengan bakso ukuran besar isi cabai yang pedas.',17000,'1 mangkok','mie-ayam-bakso-gede-mercon.jpg','tersedia','2026-12-07 00:00:00','2026-12-07 00:00:00');
INSERT INTO "menus" VALUES(9,'Mie Ayam Bakso Gede Urat','Mie Ayam','Mie ayam dengan bakso urat ukuran besar yang kenyal.',17000,'1 mangkok','mie-ayam-bakso-gede-urat.jpg','tersedia','2026-12-07 00:00:00','2026-12-07 00:00:00');
INSERT INTO "menus" VALUES(10,'Es Teh','Minuman','Es teh dingin yang menyegarkan, cocok menemani bakso dan mie ayam.',5000,'1 gelas','es-teh.jpg','tersedia','2026-12-07 00:00:00','2026-12-07 00:00:00');
CREATE TABLE "migrations" ("id" integer primary key autoincrement not null, "migration" varchar not null, "batch" integer not null);
INSERT INTO "migrations" VALUES(1,'0001_01_01_000000_create_users_table',1);
INSERT INTO "migrations" VALUES(2,'2026_10_12_000000_create_menus_table',1);
INSERT INTO "migrations" VALUES(3,'2026_12_07_000001_create_artikels_table',1);
INSERT INTO "migrations" VALUES(4,'2026_12_07_000002_create_galeris_table',1);
INSERT INTO "migrations" VALUES(5,'2026_12_07_000003_create_profil_perusahaans_table',1);
CREATE TABLE "password_reset_tokens" ("email" varchar not null, "token" varchar not null, "created_at" datetime, primary key ("email"));
CREATE TABLE "profil_perusahaans" ("id" integer primary key autoincrement not null, "nama" varchar not null, "pengelola" varchar not null, "alamat" varchar not null, "jam_operasional" varchar not null, "layanan" varchar not null, "keunggulan" varchar not null, "instagram" varchar not null, "created_at" datetime, "updated_at" datetime);
INSERT INTO "profil_perusahaans" VALUES(1,'Mie Ayam dan Bakso Al Hasra','Yayasan Al Hasra','Bojong Sari, KM 24','08.00 - 17.00','Makan di tempat','Bakso buatan sendiri','yayasan_alhasra','2026-12-07 00:00:00','2026-12-07 00:00:00');
CREATE TABLE "sessions" ("id" varchar not null, "user_id" integer, "ip_address" varchar, "user_agent" text, "payload" text not null, "last_activity" integer not null, primary key ("id"));
CREATE TABLE "users" ("id" integer primary key autoincrement not null, "name" varchar not null, "email" varchar not null, "email_verified_at" datetime, "password" varchar not null, "remember_token" varchar, "created_at" datetime, "updated_at" datetime);
INSERT INTO "users" VALUES(1,'Administrator','admin@alhasra.com',NULL,'$2y$12$ZYilIyoxzKzYNeZE9rF9aeKwQPYIj3bT6D1/wbCJYC41yxYYC5BMS',NULL,'2026-12-07 00:00:00','2026-12-07 00:00:00');
CREATE UNIQUE INDEX "users_email_unique" on "users" ("email");
CREATE INDEX "sessions_user_id_index" on "sessions" ("user_id");
CREATE INDEX "sessions_last_activity_index" on "sessions" ("last_activity");
CREATE UNIQUE INDEX "artikels_slug_unique" on "artikels" ("slug");
COMMIT;
