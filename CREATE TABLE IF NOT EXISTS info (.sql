CREATE TABLE IF NOT EXISTS info (
    mat_no TEXT PRIMARY KEY,
    fullname TEXT NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15) UNIQUE NOT NULL,
    faculty TEXT NOT NULL,
    department TEXT NOT NULL,
    sex TEXT NOT NULL,
    date TEXT NOT NULL,
    state TEXT NOT NULL,
    lga TEXT NOT NULL,
    address TEXT NOT NULL,
    password TEXT NOT NULL,
    conpassword TEXT NOT NULL
   
    
);