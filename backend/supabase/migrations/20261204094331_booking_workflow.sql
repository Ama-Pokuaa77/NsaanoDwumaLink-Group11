-- Create a booking as pending
CREATE OR REPLACE FUNCTION public.create_booking(
    p_service_id UUID,
    p_start_at TIMESTAMPTZ,
    p_end_at TIMESTAMPTZ
)
RETURNS public.bookings
LANGUAGE plpgsql
SECURITY DEFINER
SET search_path = public
AS $$
DECLARE
    v_customer_id UUID := auth.uid();
    v_worker_id UUID;
    v_booking public.bookings;
    v_local_start TIMESTAMP;
    v_local_end TIMESTAMP;
BEGIN
    IF v_customer_id IS NULL THEN
        RAISE EXCEPTION 'You must be logged in to book.';
    END IF;

    IF NOT EXISTS (
        SELECT 1
        FROM public.profiles
        WHERE id = v_customer_id
          AND role = 'customer'
    ) THEN
        RAISE EXCEPTION 'Only customers can create bookings.';
    END IF;

    IF p_start_at <= NOW() OR p_end_at <= p_start_at THEN
        RAISE EXCEPTION 'Please select a valid future time.';
    END IF;

    SELECT worker_id
    INTO v_worker_id
    FROM public.services
    WHERE id = p_service_id;

    IF v_worker_id IS NULL THEN
        RAISE EXCEPTION 'The selected service does not exist.';
    END IF;

    v_local_start := p_start_at AT TIME ZONE 'Africa/Accra';
    v_local_end := p_end_at AT TIME ZONE 'Africa/Accra';

    IF v_local_start::DATE <> v_local_end::DATE THEN
        RAISE EXCEPTION 'Bookings cannot cross midnight.';
    END IF;

    IF NOT EXISTS (
        SELECT 1
        FROM public.availability a
        WHERE a.worker_id = v_worker_id
          AND a.weekday = EXTRACT(DOW FROM v_local_start)::INTEGER
          AND v_local_start::TIME >= a.start_time
          AND v_local_end::TIME <= a.end_time
    ) THEN
        RAISE EXCEPTION
            'The requested time is outside the worker availability.';
    END IF;

    INSERT INTO public.bookings (
        customer_id,
        worker_id,
        service_id,
        start_at,
        end_at,
        status
    )
    VALUES (
        v_customer_id,
        v_worker_id,
        p_service_id,
        p_start_at,
        p_end_at,
        'pending'
    )
    RETURNING * INTO v_booking;

    RETURN v_booking;
END;
$$;

-- Worker accepts or declines a booking
CREATE OR REPLACE FUNCTION public.respond_to_booking(
    p_booking_id UUID,
    p_decision TEXT
)
RETURNS public.bookings
LANGUAGE plpgsql
SECURITY DEFINER
SET search_path = public
AS $$
DECLARE
    v_booking public.bookings;
BEGIN
    IF auth.uid() IS NULL THEN
        RAISE EXCEPTION 'You must be logged in.';
    END IF;

    IF p_decision NOT IN ('accepted', 'declined') THEN
        RAISE EXCEPTION 'Decision must be accepted or declined.';
    END IF;

    UPDATE public.bookings
    SET status = p_decision
    WHERE id = p_booking_id
      AND worker_id = auth.uid()
      AND status = 'pending'
    RETURNING * INTO v_booking;

    IF NOT FOUND THEN
        RAISE EXCEPTION
            'Booking not found, not assigned to you, or already responded to.';
    END IF;

    RETURN v_booking;
END;
$$;

-- Customer cancels a pending or accepted booking
CREATE OR REPLACE FUNCTION public.cancel_booking(
    p_booking_id UUID
)
RETURNS public.bookings
LANGUAGE plpgsql
SECURITY DEFINER
SET search_path = public
AS $$
DECLARE
    v_booking public.bookings;
BEGIN
    IF auth.uid() IS NULL THEN
        RAISE EXCEPTION 'You must be logged in.';
    END IF;

    UPDATE public.bookings
    SET status = 'cancelled'
    WHERE id = p_booking_id
      AND customer_id = auth.uid()
      AND status IN ('pending', 'accepted')
    RETURNING * INTO v_booking;

    IF NOT FOUND THEN
        RAISE EXCEPTION
            'Booking not found, not yours, or cannot be cancelled.';
    END IF;

    RETURN v_booking;
END;
$$;

-- Worker marks an accepted booking as completed
CREATE OR REPLACE FUNCTION public.complete_booking(
    p_booking_id UUID
)
RETURNS public.bookings
LANGUAGE plpgsql
SECURITY DEFINER
SET search_path = public
AS $$
DECLARE
    v_booking public.bookings;
BEGIN
    IF auth.uid() IS NULL THEN
        RAISE EXCEPTION 'You must be logged in.';
    END IF;

    UPDATE public.bookings
    SET status = 'completed'
    WHERE id = p_booking_id
      AND worker_id = auth.uid()
      AND status = 'accepted'
    RETURNING * INTO v_booking;

    IF NOT FOUND THEN
        RAISE EXCEPTION
            'Booking not found, not assigned to you, or not accepted.';
    END IF;

    RETURN v_booking;
END;
$$;

-- Restrict execution to authenticated users
REVOKE
EXECUTE ON FUNCTION public.create_booking (
    UUID,
    TIMESTAMPTZ,
    TIMESTAMPTZ
)
FROM PUBLIC;

REVOKE
EXECUTE ON FUNCTION public.respond_to_booking (UUID, TEXT)
FROM PUBLIC;

REVOKE EXECUTE ON FUNCTION public.cancel_booking (UUID) FROM PUBLIC;

REVOKE EXECUTE ON FUNCTION public.complete_booking (UUID) FROM PUBLIC;

GRANT
EXECUTE ON FUNCTION public.create_booking (
    UUID,
    TIMESTAMPTZ,
    TIMESTAMPTZ
) TO authenticated;

GRANT
EXECUTE ON FUNCTION public.respond_to_booking (UUID, TEXT) TO authenticated;

GRANT
EXECUTE ON FUNCTION public.cancel_booking (UUID) TO authenticated;

GRANT
EXECUTE ON FUNCTION public.complete_booking (UUID) TO authenticated;