     /* Estilo da Tabela */
        table {
            margin: 50px auto;
            width: 80%;
            border-collapse: collapse;
            background-color: #282a36;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }

        th, td {
            padding: 15px;
            text-align: center;
            border: 1px solid #444;
        }

        th {
            background-color: #444c5c;
            color: #00bcd4;
            font-size: 1.3rem;
        }

        td {
            background-color: #3a3e57;
            color: #aaa;
            font-size: 1.1rem;
        }

        td:hover {
            background-color: #4e5572;
            cursor: pointer;
            color: #fff;
        }

        tr:nth-child(even) td {
            background-color: #333647;
        }

        tr:nth-child(odd) td {
            background-color: #282a36;
        }

        /* Botão "Home" */
        .btn-entrar {
            background-color: #00bcd4;
            color: #fff;
            border: none;
            padding: 15px 30px;
            font-size: 1.2rem;
            cursor: pointer;
            border-radius: 5px;
            margin-top: 30px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .btn-entrar:hover {
            background-color: #008c99;
        }

        /* Rodapé */
        footer {
            margin-top: 50px;
            padding: 30px;
            background-color: #212332;
            color: #fff;
            text-align: center;
        }

        footer a {
            color: #00bcd4;
            text-decoration: none;
            font-size: 1.3rem;
            margin: 0 10px;
        }

        footer a:hover {
            text-decoration: underline;
        }

        /* Ícones de redes sociais */
        .social-icons i {
            font-size: 2rem;
            margin: 0 15px;
            transition: transform 0.3s ease;
        }

        .social-icons i:hover {
            transform: scale(1.2);
            color: #00bcd4;
        }