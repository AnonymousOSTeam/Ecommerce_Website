CREATE TABLE products (
     id INT NOT NULL ,
     name TEXT NOT NULL,
     price INT NOT NULL,
     PRIMARY KEY (id)
);

INSERT INTO `products` (`id`, `name`, `price`)
VALUES ('1', 'DCA USB-C-Series-Port-Pineapple', '12'),
         ('2', 'DCA WI-FI-Connectivity-Hoarder', '20'),
       ('3', 'DCA Black-Hacker-Suit-Hoodie', '50');