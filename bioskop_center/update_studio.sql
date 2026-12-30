USE db_pbo_bioskop;
INSERT INTO studio (nama,kapasitas) VALUES ('Studio 1',30),('Studio 2',40),('Studio 3',50),('Studio 4',60)
  ON DUPLICATE KEY UPDATE kapasitas=VALUES(kapasitas);
-- Hapus studio lama yang tidak dipakai jadwal
DELETE FROM studio WHERE nama NOT IN ('Studio 1','Studio 2','Studio 3','Studio 4')
  AND id NOT IN (SELECT studio_id FROM jadwal);
