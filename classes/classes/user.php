<?php

require_once 'database.php';

class User extends Database
{
    public function register($request)
    {
        $first_name = $request['first_name'];
        $last_name = $request['last_name'];
        $username = $request['username'];

        $password = password_hash($request['password'], PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (first_name, last_name, username, password) VALUES ('$first_name', '$last_name', '$username', '$password')";

        if ($this->conn->query($sql)) {
            header("location: ../views/login.php");
            exit;
        } else {
            die("Error: " . $this->conn->error);
        }
    }

    public function login($request)
    {
        $username = $request['username'];
        $password = $request['password'];

        $sql = "SELECT * FROM users WHERE username = '$username'";

        if ($result = $this->conn->query($sql)) {
            if ($result->num_rows == 1) {
                $user = $result->fetch_assoc();

                if (password_verify($password, $user['password'])) {
                    session_start();
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['full_name'] = $user['first_name'] . ' ' . $user['last_name'];

                    header("Location: ../views/dashboard.php");
                } else {
                    die("Invalid Credentials");
                }
            } else {
                die("Invalid Credentials");
            }
        } else {
            die("Error: " . $this->conn->error);
        }
    }

    public function update($request, $files)
    {
        $id         = $request['id'];
        $first_name = $request['first_name'];
        $last_name  = $request['last_name'];
        $username   = $request['username'];

        $sql = "UPDATE users SET first_name = '$first_name', last_name = '$last_name', username = '$username' WHERE id = $id";
    }

    public function delete($id)
    {
        $sql = "DELETE FROM users WHERE id = $id";

        if ($this->conn->query($sql)) {
            session_start();
            if ($_SESSION['user_id'] === $id) {
                $this->logout();
            } else {
                header('location: ../views/dashboard.php');
                exit;
            }
        } else {
            die('Error deleting the account: ' . $this->conn->error);
        }
    }

    public function logout()
    {
        session_start();
        session_unset();
        session_destroy();

        header('location: ../views/login.php');
        exit;
    }

    public function getProduct($id) {
        $sql = "SELECT * FROM products WHERE id = $id";

        if ($result = $this->conn->query($sql)) {
            return $result->fetch_assoc();
        } else {
            die("Error retrieving the product: " . $this->conn->error);
        }
    }

    public function displayProducts()
    {
        $sql = "SELECT * FROM products ORDER BY id DESC";
        $result = $this->conn->query($sql);

        $rows = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
        }
        return $rows;
    }

    public function addProduct($request)
    {
        $product_name = $request['product_name'];
        $price = $request['price'];
        $quantity = $request['quantity'];

        $sql = "INSERT INTO products (product_name, price, quantity) VALUES ('$product_name', '$price', '$quantity')";

        if ($this->conn->query($sql)) {
            header("location: ../views/dashboard.php");
            exit;
        } else {
            die("Error: " . $this->conn->error);
        }
    }

    public function updateProduct($request)
    {
        $id = $request['id'];
        $product_name = $request['product_name'];
        $price = $request['price'];
        $quantity = $request['quantity'];

        $sql = "UPDATE products SET product_name = '$product_name', price = '$price', quantity = '$quantity' WHERE id = $id";

        if ($this->conn->query($sql)) {
            return true;
        } else {
            die("Error updating the product: " . $this->conn->error);
        }
    }

    public function updateQuantity($id, $newQty)
    {
        $sql = "UPDATE products SET quantity = $newQty WHERE id = $id";

        if ($this->conn->query($sql)) {
            return true;
        } else {
            die("Error updating the quantity: " . $this->conn->error);
        }
    }

    public function deleteProduct($id)
    {
        $sql = "DELETE FROM products WHERE id = $id";

        if ($this->conn->query($sql)) {
            header('location: ../views/dashboard.php');
            exit;
        } else {
            die('Error deleting the product: ' . $this->conn->error);
        }
    }
}
?>