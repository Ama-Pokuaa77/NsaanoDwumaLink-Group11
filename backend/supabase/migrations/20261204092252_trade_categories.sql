INSERT INTO
    public.trade_categories (name)
VALUES ('Tailoring'),
    ('Carpentry'),
    ('Plumbing'),
    ('Electrical'),
    ('Mechanics') ON CONFLICT (name) DO NOTHING;