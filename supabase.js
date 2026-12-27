import { createClient } from
'https://cdn.jsdelivr.net/npm/@supabase/supabase-js/+esm';

const SUPABASE_URL =
'https://jhfiowdejppicgxmyebj.supabase.co';

const SUPABASE_PUBLISHABLE_KEY =
'sb_publishable_5H5Qze-J9_z7UoZkGHDGbw_xIk7XYie';

const supabase = createClient(
    SUPABASE_URL,
    SUPABASE_PUBLISHABLE_KEY
);