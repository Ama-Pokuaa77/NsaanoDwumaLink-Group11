-- PHASE 5: RLS and database privileges
-- Safe to rerun: policies are dropped before being recreated.

-- Enable RLS on all application tables.
ALTER TABLE public.neighborhoods ENABLE ROW LEVEL SECURITY;

ALTER TABLE public.trade_categories ENABLE ROW LEVEL SECURITY;

ALTER TABLE public.profiles ENABLE ROW LEVEL SECURITY;

ALTER TABLE public.worker_profiles ENABLE ROW LEVEL SECURITY;

ALTER TABLE public.worker_trades ENABLE ROW LEVEL SECURITY;

ALTER TABLE public.services ENABLE ROW LEVEL SECURITY;

ALTER TABLE public.worker_photos ENABLE ROW LEVEL SECURITY;

ALTER TABLE public.availability ENABLE ROW LEVEL SECURITY;

ALTER TABLE public.bookings ENABLE ROW LEVEL SECURITY;

ALTER TABLE public.reviews ENABLE ROW LEVEL SECURITY;

GRANT USAGE ON SCHEMA public TO anon, authenticated;

-- Lookup tables: publicly readable; changes are made by project admins
-- through the Supabase dashboard or SQL Editor.
GRANT
SELECT ON public.neighborhoods, public.trade_categories TO anon, authenticated;

DROP POLICY IF EXISTS "Read neighborhoods" ON public.neighborhoods;

CREATE POLICY "Read neighborhoods" ON public.neighborhoods FOR
SELECT TO anon, authenticated USING (true);

DROP POLICY IF EXISTS "Read trades" ON public.trade_categories;

CREATE POLICY "Read trades" ON public.trade_categories FOR
SELECT TO anon, authenticated USING (true);

-- PROFILES
-- Do not expose phone numbers through ordinary profile queries.
REVOKE ALL ON public.profiles FROM anon, authenticated;

GRANT
SELECT (
        id, full_name, role, neighborhood_id, created_at
    ) ON public.profiles TO anon, authenticated;

GRANT
INSERT (
        id,
        full_name,
        role,
        phone,
        neighborhood_id
    ) ON public.profiles TO authenticated;

GRANT
UPDATE (
    full_name,
    phone,
    neighborhood_id
) ON public.profiles TO authenticated;

DROP POLICY IF EXISTS "Read own or verified worker profiles" ON public.profiles;

CREATE POLICY "Read own or verified worker profiles" ON public.profiles FOR
SELECT TO anon, authenticated USING (
        id = auth.uid ()
        OR (
            role = 'worker'
            AND EXISTS (
                SELECT 1
                FROM public.worker_profiles wp
                WHERE
                    wp.profile_id = profiles.id
                    AND wp.verification_status = 'verified'
            )
        )
    );

DROP POLICY IF EXISTS "Create own profile" ON public.profiles;

CREATE POLICY "Create own profile" ON public.profiles FOR
INSERT
    TO authenticated
WITH
    CHECK (
        id = auth.uid ()
        AND role IN ('customer', 'worker')
    );

DROP POLICY IF EXISTS "Update own profile" ON public.profiles;

CREATE POLICY "Update own profile" ON public.profiles FOR
UPDATE TO authenticated USING (id = auth.uid ())
WITH
    CHECK (id = auth.uid ());

-- WORKER PROFILES
GRANT SELECT ON public.worker_profiles TO anon, authenticated;

GRANT
INSERT
,
UPDATE,
DELETE ON public.worker_profiles TO authenticated;

DROP POLICY IF EXISTS "Read verified or own worker profile" ON public.worker_profiles;

CREATE POLICY "Read verified or own worker profile" ON public.worker_profiles FOR
SELECT TO anon, authenticated USING (
        verification_status = 'verified'
        OR profile_id = auth.uid ()
    );

DROP POLICY IF EXISTS "Worker creates own worker profile" ON public.worker_profiles;

CREATE POLICY "Worker creates own worker profile" ON public.worker_profiles FOR
INSERT
    TO authenticated
WITH
    CHECK (
        profile_id = auth.uid ()
        AND EXISTS (
            SELECT 1
            FROM public.profiles p
            WHERE
                p.id = auth.uid ()
                AND p.role = 'worker'
        )
    );

DROP POLICY IF EXISTS "Worker updates own worker profile" ON public.worker_profiles;

CREATE POLICY "Worker updates own worker profile" ON public.worker_profiles FOR
UPDATE TO authenticated USING (profile_id = auth.uid ())
WITH
    CHECK (profile_id = auth.uid ());

-- WORKER TRADES
GRANT SELECT ON public.worker_trades TO anon, authenticated;

GRANT INSERT , DELETE ON public.worker_trades TO authenticated;

DROP POLICY IF EXISTS "Read verified worker trades" ON public.worker_trades;

CREATE POLICY "Read verified worker trades" ON public.worker_trades FOR
SELECT TO anon, authenticated USING (
        EXISTS (
            SELECT 1
            FROM public.worker_profiles wp
            WHERE
                wp.profile_id = worker_trades.worker_id
                AND (
                    wp.verification_status = 'verified'
                    OR wp.profile_id = auth.uid ()
                )
        )
    );

DROP POLICY IF EXISTS "Workers manage own trades" ON public.worker_trades;

CREATE POLICY "Workers manage own trades" ON public.worker_trades FOR
INSERT
    TO authenticated
WITH
    CHECK (worker_id = auth.uid ());

DROP POLICY IF EXISTS "Workers remove own trades" ON public.worker_trades;

CREATE POLICY "Workers remove own trades" ON public.worker_trades FOR DELETE TO authenticated USING (worker_id = auth.uid ());

-- SERVICES
GRANT SELECT ON public.services TO anon, authenticated;

GRANT INSERT , UPDATE, DELETE ON public.services TO authenticated;

DROP POLICY IF EXISTS "Read services of verified workers" ON public.services;

CREATE POLICY "Read services of verified workers" ON public.services FOR
SELECT TO anon, authenticated USING (
        EXISTS (
            SELECT 1
            FROM public.worker_profiles wp
            WHERE
                wp.profile_id = services.worker_id
                AND (
                    wp.verification_status = 'verified'
                    OR wp.profile_id = auth.uid ()
                )
        )
    );

DROP POLICY IF EXISTS "Workers create own services" ON public.services;

CREATE POLICY "Workers create own services" ON public.services FOR
INSERT
    TO authenticated
WITH
    CHECK (worker_id = auth.uid ());

DROP POLICY IF EXISTS "Workers update own services" ON public.services;

CREATE POLICY "Workers update own services" ON public.services FOR
UPDATE TO authenticated USING (worker_id = auth.uid ())
WITH
    CHECK (worker_id = auth.uid ());

DROP POLICY IF EXISTS "Workers delete own services" ON public.services;

CREATE POLICY "Workers delete own services" ON public.services FOR DELETE TO authenticated USING (worker_id = auth.uid ());

-- WORKER PHOTOS
GRANT SELECT ON public.worker_photos TO anon, authenticated;

GRANT
INSERT
,
UPDATE,
DELETE ON public.worker_photos TO authenticated;

DROP POLICY IF EXISTS "Read verified worker photos" ON public.worker_photos;

CREATE POLICY "Read verified worker photos" ON public.worker_photos FOR
SELECT TO anon, authenticated USING (
        EXISTS (
            SELECT 1
            FROM public.worker_profiles wp
            WHERE
                wp.profile_id = worker_photos.worker_id
                AND (
                    wp.verification_status = 'verified'
                    OR wp.profile_id = auth.uid ()
                )
        )
    );

DROP POLICY IF EXISTS "Workers manage own photos" ON public.worker_photos;

CREATE POLICY "Workers manage own photos" ON public.worker_photos FOR
INSERT
    TO authenticated
WITH
    CHECK (worker_id = auth.uid ());

DROP POLICY IF EXISTS "Workers update own photos" ON public.worker_photos;

CREATE POLICY "Workers update own photos" ON public.worker_photos FOR
UPDATE TO authenticated USING (worker_id = auth.uid ())
WITH
    CHECK (worker_id = auth.uid ());

DROP POLICY IF EXISTS "Workers delete own photos" ON public.worker_photos;

CREATE POLICY "Workers delete own photos" ON public.worker_photos FOR DELETE TO authenticated USING (worker_id = auth.uid ());

-- AVAILABILITY
GRANT SELECT ON public.availability TO anon, authenticated;

GRANT
INSERT
,
UPDATE,
DELETE ON public.availability TO authenticated;

DROP POLICY IF EXISTS "Read verified worker availability" ON public.availability;

CREATE POLICY "Read verified worker availability" ON public.availability FOR
SELECT TO anon, authenticated USING (
        EXISTS (
            SELECT 1
            FROM public.worker_profiles wp
            WHERE
                wp.profile_id = availability.worker_id
                AND (
                    wp.verification_status = 'verified'
                    OR wp.profile_id = auth.uid ()
                )
        )
    );

DROP POLICY IF EXISTS "Workers manage own availability" ON public.availability;

CREATE POLICY "Workers manage own availability" ON public.availability FOR
INSERT
    TO authenticated
WITH
    CHECK (worker_id = auth.uid ());

DROP POLICY IF EXISTS "Workers update own availability" ON public.availability;

CREATE POLICY "Workers update own availability" ON public.availability FOR
UPDATE TO authenticated USING (worker_id = auth.uid ())
WITH
    CHECK (worker_id = auth.uid ());

DROP POLICY IF EXISTS "Workers delete own availability" ON public.availability;

CREATE POLICY "Workers delete own availability" ON public.availability FOR DELETE TO authenticated USING (worker_id = auth.uid ());

-- BOOKINGS
-- Users can read bookings where they are the customer or worker.
-- Inserts/status changes should go through the Phase 4 RPC functions.
GRANT SELECT ON public.bookings TO authenticated;

DROP POLICY IF EXISTS "Customers and workers read own bookings" ON public.bookings;

CREATE POLICY "Customers and workers read own bookings" ON public.bookings FOR
SELECT TO authenticated USING (
        customer_id = auth.uid ()
        OR worker_id = auth.uid ()
    );

-- REVIEWS
GRANT SELECT ON public.reviews TO anon, authenticated;

GRANT INSERT ON public.reviews TO authenticated;

DROP POLICY IF EXISTS "Read reviews" ON public.reviews;

CREATE POLICY "Read reviews" ON public.reviews FOR
SELECT TO anon, authenticated USING (true);

DROP POLICY IF EXISTS "Customers review completed bookings" ON public.reviews;

CREATE POLICY "Customers review completed bookings" ON public.reviews FOR
INSERT
    TO authenticated
WITH
    CHECK (
        EXISTS (
            SELECT 1
            FROM public.bookings b
            WHERE
                b.id = reviews.booking_id
                AND b.customer_id = auth.uid ()
                AND b.status = 'completed'
        )
    );

-- No UPDATE or DELETE policy for reviews:
-- reviews are not editable through ordinary client requests.

REVOKE
INSERT
,
UPDATE,
DELETE ON public.worker_profiles
FROM authenticated;

GRANT
INSERT (
        profile_id,
        bio,
        experience_years
    ) ON public.worker_profiles TO authenticated;

GRANT
UPDATE (bio, experience_years) ON public.worker_profiles TO authenticated;