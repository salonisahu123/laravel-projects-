<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact Us</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f4f4f4;
    }

    .container {
      width: 50%;
      margin: 50px auto;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      text-align: center;
    }

    h2 {
      color: #333;
    }

    p {
      font-size: 16px;
      color: #555;
      margin: 5px 0;
    }

    input,
    textarea {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    button {
      width: 100%;
      padding: 10px;
      background: #3399ff;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    button:hover {
      background: #0073e6;
    }

    .contact-info {
      margin-top: 20px;
      padding: 15px;
      background: #f9f9f9;
      border-radius: 5px;
    }

    /* ✅ Responsive adjustments */
    @media (max-width: 768px) {
      .container {
        width: 90%;
        margin: 20px auto;
        padding: 15px;
      }

      p {
        font-size: 14px;
      }
    }

    @media (max-width: 480px) {
      h2 {
        font-size: 20px;
      }

      input,
      textarea,
      button {
        font-size: 16px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Contact Us</h2>
    <div class="contact-info">
      <p><strong>Email:</strong> etiop2706@gmail.com</p>
      <p>
        <strong>Address:</strong> ETIOP MART<br />
        Ayushman Bhavan,<br />
        Near Sri Nath Vihar,<br />
        Sarvodaya Nagar,<br />
        Chilla Road, Banda<br />
        Banda, UP, Pin..210001
      </p>
    </div>
    <form action="#" method="POST">
      <label for="name">Name</label>
      <input type="text" id="name" name="name" required />

      <label for="email">Email</label>
      <input type="email" id="email" name="email" required />

      <label for="message">Message</label>
      <textarea id="message" name="message" rows="5" required></textarea>

      <button type="submit">Send Message</button>
    </form>
  </div>
</body>
</html>
