CREATE TABLE awel (
    id SERIAL PRIMARY KEY,
    password TEXT NOT NULL,
    conpassword TEXT NOT NULL,
    name TEXT NOT NULL, 
    phone TEXT NOT NULL,
    address TEXT NOT NULL,
    profile BYTEA NOT NULL
);