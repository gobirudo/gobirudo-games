-- 10 cartas de exemplo (opcional, marcado na tela de primeiro acesso).
-- Sem capas: o comprador sobe as imagens pelo admin. Pode apagar tudo depois.
INSERT INTO jogos (nome, franquia, plataforma, genero, nota, vezes_zerado, ultimo_ano_jogado, status, hype, progresso, online, comentario) VALUES
('Chrono Trigger', 'Chrono', 'SNES', 'JRPG', 10.5, 3, 2024, 'zerado', NULL, NULL, 0, 'Exemplo: carta lendaria. Edite ou apague no admin.'),
('Super Metroid', 'Metroid', 'SNES', 'Ação', 9.6, 2, 2023, 'zerado', NULL, NULL, 0, 'Exemplo de carta epica.'),
('The Legend of Zelda: Ocarina of Time', 'Zelda', 'N64', 'Aventura', 9.8, 2, 2022, 'zerado', NULL, NULL, 0, NULL),
('Castlevania: Symphony of the Night', 'Castlevania', 'PS1', 'Ação', 9.3, 1, 2021, 'zerado', NULL, NULL, 0, NULL),
('Hollow Knight', NULL, 'PC', 'Metroidvania', 8.7, 1, 2025, 'zerado', NULL, NULL, 0, NULL),
('Stardew Valley', NULL, 'PC', 'Simulação', 7.5, 0, 2025, 'zerado', NULL, NULL, 0, NULL),
('Final Fantasy VII', 'Final Fantasy', 'PS1', 'JRPG', NULL, 0, 2026, 'jogando', NULL, 40, 0, 'Exemplo de "jogando agora" com progresso.'),
('Rocket League', NULL, 'PC', 'Esporte', NULL, 0, 2026, 'jogando', NULL, NULL, 1, 'Exemplo de jogo online.'),
('Hades II', 'Hades', 'PC', 'Roguelike', NULL, 0, NULL, 'wishlist', 5, NULL, 0, 'Exemplo de wishlist com hype 5.'),
('Dark Souls', 'Souls', 'PS3', 'Ação', 6.0, 0, 2020, 'dropado', NULL, NULL, 0, 'Exemplo de carta dropada.');
