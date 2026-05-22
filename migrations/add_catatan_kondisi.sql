-- Migration: add_catatan_kondisi
-- Adds `catatan_kondisi` column to `peminjaman` table if missing
ALTER TABLE peminjaman
  ADD COLUMN catatan_kondisi TEXT AFTER status;