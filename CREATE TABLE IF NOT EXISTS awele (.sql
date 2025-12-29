CREATE TABLE IF NOT EXISTS awele (
    id TEXT PRIMARY KEY,
    password TEXT NOT NULL,
    conpassword TEXT NOT NULL,
    name TEXT NOT NULL, 
    phone TEXT NOT NULL,
    address TEXT NOT NULL
    
);
-- INSERT INTO awele (id, password, conpassword, name, phone, address)
-- VALUES (
--     'e',
--     '2222',
--     '2222',
--     'jjjjjf',
--     'lklkklk',
--     'kjkjjjjj'
--   );
-- UPDATE awele set password = '3333' WHERE id = 'eee';
-- SELECT * FROM awele;
SELECT password FROM AWELE WHERE id = 'eee';