CREATE EXTENSION IF NOT EXISTS btree_gist;

ALTER TABLE public.bookings
ADD CONSTRAINT no_overlapping_accepted_bookings EXCLUDE USING gist (
    worker_id
    WITH
        =,
        tstzrange (start_at, end_at, '[)')
    WITH
        &&
)
WHERE (status = 'accepted');