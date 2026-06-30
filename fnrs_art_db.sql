-- Create 'users' table with additional columns for created and updated timestamps
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(100),
  last_name VARCHAR(100),
  email VARCHAR(100) UNIQUE,
  password VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Inserting data into 'users' table
INSERT INTO users (first_name, last_name, email, password)
VALUES 
  ('Ahmed', 'Ali', 'ahmed@example.com', 'hashedpassword1'),
  ('Sara', 'Mohamed', 'sara@example.com', 'hashedpassword2'),
  ('Ali', 'Khaled', 'ali@example.com', 'hashedpassword3'),
  ('Mona', 'Fahad', 'mona@example.com', 'hashedpassword4'),
  ('Omar', 'Sami', 'omar@example.com', 'hashedpassword5');

-- Create 'products' table for storing product details
CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255),
  description TEXT,
  price DECIMAL(10, 2),
  size VARCHAR(50),
  image VARCHAR(255)  -- Added image column for storing product image paths
);

-- Inserting data into 'products' table with image links
INSERT INTO products (title, description, price, size, image)
VALUES 
  ('Art Piece 1', 'Beautiful abstract art piece', 100.00, 'Medium', '/images/img1.jpg'),
  ('Art Piece 2', 'Modern art piece with bright colors', 150.50, 'Large', '/images/img2.jpg'),
  ('Art Piece 3', 'Hand-painted landscape painting', 200.00, 'Small', '/images/img3.jpg'),
  ('Art Piece 4', 'Black and white minimalist artwork', 75.00, 'Medium', '/images/img4.jpg'),
  ('Art Piece 5', 'Classic portrait of a woman', 120.00, 'Large', '/images/img5.jpg');

-- Create 'contact_messages' table for storing contact messages
CREATE TABLE contact_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(100),
  last_name VARCHAR(100),
  email VARCHAR(100),
  mobile VARCHAR(20),
  message TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Inserting data into 'contact_messages' table
INSERT INTO contact_messages (first_name, last_name, email, mobile, message)
VALUES 
  ('Ali', 'Al-Derawi', 'ali@example.com', '1234567890', 'I would like to know more about your products.'),
  ('Sara', 'Al-Sabah', 'sara@example.com', '0987654321', 'I am interested in purchasing some artwork. Can you share more details?'),
  ('John', 'Doe', 'john.doe@example.com', '1122334455', 'I have a question about the shipping options available.'),
  ('Mona', 'Al-Jassim', 'mona@example.com', '5566778899', 'Can you please provide me with pricing details for custom art pieces?'),
  ('Faisal', 'Al-Khaled', 'faisal@example.com', '6677889900', 'I would like to inquire about your return policy and payment methods.');
