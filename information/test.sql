--
-- PostgreSQL database dump
--

\restrict Bg5OBJ8bZ3IZILw4iYeFJiXbir9FowlIhQpC62vIqNy8e2DyiYfjVaxBQwLVFvt

-- Dumped from database version 18.7
-- Dumped by pg_dump version 18.7

-- Started on 2026-12-05 20:13:52

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- TOC entry 245 (class 1255 OID 24869)
-- Name: generate_billings_warning(); Type: FUNCTION; Schema: public; Owner: postgres
--

CREATE FUNCTION public.generate_billings_warning() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
            BEGIN
                IF NEW."Status" = 'Pending'
                   AND (
                       SELECT COUNT(*)
                       FROM "Billings"
                       WHERE "ProfileId" = NEW."ProfileId"
                         AND "Status" = 'Pending'
                   ) >= 3 THEN
                    UPDATE "Billings"
                    SET "Status" = 'Warning'
                    WHERE "BillingId" = NEW."BillingId";
                END IF;

                RETURN NEW;
            END;
            $$;


ALTER FUNCTION public.generate_billings_warning() OWNER TO postgres;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- TOC entry 242 (class 1259 OID 16948)
-- Name: Billings; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public."Billings" (
    "BillingId" bigint NOT NULL,
    "ProfileId" bigint NOT NULL,
    "AmountDue" numeric(10,2) NOT NULL,
    "PaymentMethod" character varying(50) NOT NULL,
    "Status" character varying(50) NOT NULL,
    "Date" date NOT NULL
);


ALTER TABLE public."Billings" OWNER TO postgres;

--
-- TOC entry 241 (class 1259 OID 16947)
-- Name: Billings_BillingId_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public."Billings_BillingId_seq"
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public."Billings_BillingId_seq" OWNER TO postgres;

--
-- TOC entry 5157 (class 0 OID 0)
-- Dependencies: 241
-- Name: Billings_BillingId_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public."Billings_BillingId_seq" OWNED BY public."Billings"."BillingId";


--
-- TOC entry 235 (class 1259 OID 16868)
-- Name: Classes; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public."Classes" (
    "ClassId" bigint NOT NULL,
    "TrainerId" bigint NOT NULL,
    "RoomId" bigint NOT NULL,
    "TypeOfSession" character varying(100) NOT NULL,
    "StartTime" timestamp(0) without time zone NOT NULL,
    "EndTime" timestamp(0) without time zone NOT NULL
);


ALTER TABLE public."Classes" OWNER TO postgres;

--
-- TOC entry 234 (class 1259 OID 16867)
-- Name: Classes_ClassId_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public."Classes_ClassId_seq"
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public."Classes_ClassId_seq" OWNER TO postgres;

--
-- TOC entry 5158 (class 0 OID 0)
-- Dependencies: 234
-- Name: Classes_ClassId_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public."Classes_ClassId_seq" OWNED BY public."Classes"."ClassId";


--
-- TOC entry 238 (class 1259 OID 16908)
-- Name: Equipment; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public."Equipment" (
    "EquipmentId" bigint NOT NULL,
    "RoomId" bigint NOT NULL,
    "Name" character varying(100) NOT NULL,
    "Category" character varying(100) NOT NULL
);


ALTER TABLE public."Equipment" OWNER TO postgres;

--
-- TOC entry 237 (class 1259 OID 16907)
-- Name: Equipment_EquipmentId_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public."Equipment_EquipmentId_seq"
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public."Equipment_EquipmentId_seq" OWNER TO postgres;

--
-- TOC entry 5159 (class 0 OID 0)
-- Dependencies: 237
-- Name: Equipment_EquipmentId_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public."Equipment_EquipmentId_seq" OWNED BY public."Equipment"."EquipmentId";


--
-- TOC entry 224 (class 1259 OID 16782)
-- Name: FitnessGoals; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public."FitnessGoals" (
    "FitnessGoalId" bigint NOT NULL,
    "ProfileId" bigint NOT NULL,
    "FatPercentage" numeric(5,2) NOT NULL,
    "Weight" numeric(6,2) NOT NULL,
    "DateSet" date,
    "DateGoal" date
);


ALTER TABLE public."FitnessGoals" OWNER TO postgres;

--
-- TOC entry 223 (class 1259 OID 16781)
-- Name: FitnessGoals_FitnessGoalId_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public."FitnessGoals_FitnessGoalId_seq"
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public."FitnessGoals_FitnessGoalId_seq" OWNER TO postgres;

--
-- TOC entry 5160 (class 0 OID 0)
-- Dependencies: 223
-- Name: FitnessGoals_FitnessGoalId_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public."FitnessGoals_FitnessGoalId_seq" OWNED BY public."FitnessGoals"."FitnessGoalId";


--
-- TOC entry 226 (class 1259 OID 16800)
-- Name: HealthMetrics; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public."HealthMetrics" (
    "HealthMetricId" bigint NOT NULL,
    "ProfileId" bigint NOT NULL,
    "Date" date NOT NULL,
    "Weight" numeric(6,2) NOT NULL,
    "Height" numeric(5,2) NOT NULL,
    "HeartRate" integer NOT NULL,
    "FatPercentage" numeric(5,2) NOT NULL
);


ALTER TABLE public."HealthMetrics" OWNER TO postgres;

--
-- TOC entry 225 (class 1259 OID 16799)
-- Name: HealthMetrics_HealthMetricId_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public."HealthMetrics_HealthMetricId_seq"
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public."HealthMetrics_HealthMetricId_seq" OWNER TO postgres;

--
-- TOC entry 5161 (class 0 OID 0)
-- Dependencies: 225
-- Name: HealthMetrics_HealthMetricId_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public."HealthMetrics_HealthMetricId_seq" OWNED BY public."HealthMetrics"."HealthMetricId";


--
-- TOC entry 240 (class 1259 OID 16924)
-- Name: Issues; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public."Issues" (
    "IssueId" bigint NOT NULL,
    "ProfileId" bigint NOT NULL,
    "EquipmentId" bigint NOT NULL,
    "Issue" text NOT NULL,
    "Status" character varying(50) NOT NULL
);


ALTER TABLE public."Issues" OWNER TO postgres;

--
-- TOC entry 239 (class 1259 OID 16923)
-- Name: Issues_IssueId_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public."Issues_IssueId_seq"
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public."Issues_IssueId_seq" OWNER TO postgres;

--
-- TOC entry 5162 (class 0 OID 0)
-- Dependencies: 239
-- Name: Issues_IssueId_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public."Issues_IssueId_seq" OWNED BY public."Issues"."IssueId";


--
-- TOC entry 231 (class 1259 OID 16846)
-- Name: Magazines; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public."Magazines" (
    "MagazineId" bigint NOT NULL,
    "ReleaseDate" date NOT NULL,
    "Title" character varying(255) NOT NULL,
    "Content" text NOT NULL,
    "SubscriptionId" bigint NOT NULL
);


ALTER TABLE public."Magazines" OWNER TO postgres;

--
-- TOC entry 230 (class 1259 OID 16845)
-- Name: Magazines_MagazineId_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public."Magazines_MagazineId_seq"
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public."Magazines_MagazineId_seq" OWNER TO postgres;

--
-- TOC entry 5163 (class 0 OID 0)
-- Dependencies: 230
-- Name: Magazines_MagazineId_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public."Magazines_MagazineId_seq" OWNED BY public."Magazines"."MagazineId";


--
-- TOC entry 236 (class 1259 OID 16890)
-- Name: MemberClasses; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public."MemberClasses" (
    "ProfileId" bigint NOT NULL,
    "ClassId" bigint NOT NULL
);


ALTER TABLE public."MemberClasses" OWNER TO postgres;

--
-- TOC entry 222 (class 1259 OID 16766)
-- Name: Profile; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public."Profile" (
    "ProfileId" bigint NOT NULL,
    "EmailAddress" character varying(100) NOT NULL,
    "Gender" character(1) NOT NULL,
    "DateOfBirth" date NOT NULL,
    "FirstName" character varying(100) NOT NULL,
    "LastName" character varying(100) NOT NULL,
    "AreaCode" character(3) NOT NULL,
    "LocalNumber" character varying(8) NOT NULL,
    "Role" character varying(50) NOT NULL,
    "Password" character varying(255)
);


ALTER TABLE public."Profile" OWNER TO postgres;

--
-- TOC entry 229 (class 1259 OID 16828)
-- Name: ProfileSubscription; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public."ProfileSubscription" (
    "ProfileId" bigint NOT NULL,
    "SubscriptionId" bigint NOT NULL
);


ALTER TABLE public."ProfileSubscription" OWNER TO postgres;

--
-- TOC entry 221 (class 1259 OID 16765)
-- Name: Profile_ProfileId_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public."Profile_ProfileId_seq"
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public."Profile_ProfileId_seq" OWNER TO postgres;

--
-- TOC entry 5164 (class 0 OID 0)
-- Dependencies: 221
-- Name: Profile_ProfileId_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public."Profile_ProfileId_seq" OWNED BY public."Profile"."ProfileId";


--
-- TOC entry 233 (class 1259 OID 16859)
-- Name: Rooms; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public."Rooms" (
    "RoomId" bigint NOT NULL,
    "Capacity" integer NOT NULL
);


ALTER TABLE public."Rooms" OWNER TO postgres;

--
-- TOC entry 232 (class 1259 OID 16858)
-- Name: Rooms_RoomId_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public."Rooms_RoomId_seq"
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public."Rooms_RoomId_seq" OWNER TO postgres;

--
-- TOC entry 5165 (class 0 OID 0)
-- Dependencies: 232
-- Name: Rooms_RoomId_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public."Rooms_RoomId_seq" OWNED BY public."Rooms"."RoomId";


--
-- TOC entry 228 (class 1259 OID 16819)
-- Name: Subscription; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public."Subscription" (
    "SubscriptionId" bigint NOT NULL,
    "Category" character varying(100) NOT NULL,
    "ReleaseFrequency" character varying(50) NOT NULL
);


ALTER TABLE public."Subscription" OWNER TO postgres;

--
-- TOC entry 227 (class 1259 OID 16818)
-- Name: Subscription_SubscriptionId_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public."Subscription_SubscriptionId_seq"
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public."Subscription_SubscriptionId_seq" OWNER TO postgres;

--
-- TOC entry 5166 (class 0 OID 0)
-- Dependencies: 227
-- Name: Subscription_SubscriptionId_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public."Subscription_SubscriptionId_seq" OWNED BY public."Subscription"."SubscriptionId";


--
-- TOC entry 244 (class 1259 OID 24813)
-- Name: SubscriptionsView; Type: VIEW; Schema: public; Owner: postgres
--

CREATE VIEW public."SubscriptionsView" AS
 SELECT "ProfileId",
    "SubscriptionId"
   FROM public."ProfileSubscription";


ALTER VIEW public."SubscriptionsView" OWNER TO postgres;

--
-- TOC entry 220 (class 1259 OID 16638)
-- Name: migrations; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.migrations (
    id integer NOT NULL,
    migration character varying(255) NOT NULL,
    batch integer NOT NULL
);


ALTER TABLE public.migrations OWNER TO postgres;

--
-- TOC entry 219 (class 1259 OID 16637)
-- Name: migrations_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.migrations_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.migrations_id_seq OWNER TO postgres;

--
-- TOC entry 5167 (class 0 OID 0)
-- Dependencies: 219
-- Name: migrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.migrations_id_seq OWNED BY public.migrations.id;


--
-- TOC entry 243 (class 1259 OID 16971)
-- Name: sessions; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.sessions (
    id character varying(255) NOT NULL,
    user_id bigint,
    ip_address character varying(45),
    user_agent text,
    payload text NOT NULL,
    last_activity integer NOT NULL
);


ALTER TABLE public.sessions OWNER TO postgres;

--
-- TOC entry 4933 (class 2604 OID 16951)
-- Name: Billings BillingId; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."Billings" ALTER COLUMN "BillingId" SET DEFAULT nextval('public."Billings_BillingId_seq"'::regclass);


--
-- TOC entry 4930 (class 2604 OID 16871)
-- Name: Classes ClassId; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."Classes" ALTER COLUMN "ClassId" SET DEFAULT nextval('public."Classes_ClassId_seq"'::regclass);


--
-- TOC entry 4931 (class 2604 OID 16911)
-- Name: Equipment EquipmentId; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."Equipment" ALTER COLUMN "EquipmentId" SET DEFAULT nextval('public."Equipment_EquipmentId_seq"'::regclass);


--
-- TOC entry 4925 (class 2604 OID 16785)
-- Name: FitnessGoals FitnessGoalId; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."FitnessGoals" ALTER COLUMN "FitnessGoalId" SET DEFAULT nextval('public."FitnessGoals_FitnessGoalId_seq"'::regclass);


--
-- TOC entry 4926 (class 2604 OID 16803)
-- Name: HealthMetrics HealthMetricId; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."HealthMetrics" ALTER COLUMN "HealthMetricId" SET DEFAULT nextval('public."HealthMetrics_HealthMetricId_seq"'::regclass);


--
-- TOC entry 4932 (class 2604 OID 16927)
-- Name: Issues IssueId; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."Issues" ALTER COLUMN "IssueId" SET DEFAULT nextval('public."Issues_IssueId_seq"'::regclass);


--
-- TOC entry 4928 (class 2604 OID 16849)
-- Name: Magazines MagazineId; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."Magazines" ALTER COLUMN "MagazineId" SET DEFAULT nextval('public."Magazines_MagazineId_seq"'::regclass);


--
-- TOC entry 4924 (class 2604 OID 16769)
-- Name: Profile ProfileId; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."Profile" ALTER COLUMN "ProfileId" SET DEFAULT nextval('public."Profile_ProfileId_seq"'::regclass);


--
-- TOC entry 4929 (class 2604 OID 16862)
-- Name: Rooms RoomId; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."Rooms" ALTER COLUMN "RoomId" SET DEFAULT nextval('public."Rooms_RoomId_seq"'::regclass);


--
-- TOC entry 4927 (class 2604 OID 16822)
-- Name: Subscription SubscriptionId; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."Subscription" ALTER COLUMN "SubscriptionId" SET DEFAULT nextval('public."Subscription_SubscriptionId_seq"'::regclass);


--
-- TOC entry 4923 (class 2604 OID 16641)
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- TOC entry 5150 (class 0 OID 16948)
-- Dependencies: 242
-- Data for Name: Billings; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public."Billings" ("BillingId", "ProfileId", "AmountDue", "PaymentMethod", "Status", "Date") FROM stdin;
2	1	49.99	Credit Card	Pending	2026-11-01
3	2	59.99	Debit Card	Paid	2026-11-01
4	3	29.99	Debit Card	Paid	2026-10-15
6	2	5.00	Credit Card	Pending	2026-12-05
5	4	29.99	Credit Card	Pending	2026-11-15
1	1	49.99	Credit Card	Pending	2026-10-01
7	1	5.00	Credit Card	Warning	2026-12-05
\.


--
-- TOC entry 5143 (class 0 OID 16868)
-- Dependencies: 235
-- Data for Name: Classes; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public."Classes" ("ClassId", "TrainerId", "RoomId", "TypeOfSession", "StartTime", "EndTime") FROM stdin;
3	3	2	Group	2027-02-03 09:00:00	2027-02-03 10:00:00
4	4	2	Personal	2027-02-03 11:00:00	2027-02-03 12:00:00
5	3	3	Group	2027-02-04 09:00:00	2027-02-04 10:00:00
6	4	3	Personal	2027-02-04 11:00:00	2027-02-04 12:00:00
7	3	4	Group	2027-02-05 09:00:00	2027-02-05 10:00:00
8	4	4	Personal	2027-02-05 11:00:00	2027-02-05 12:00:00
9	3	5	Group	2027-02-06 09:00:00	2027-02-06 10:00:00
10	4	5	Personal	2027-02-06 11:00:00	2027-02-06 12:00:00
0	3	1	Personal	2027-02-03 09:00:00	2027-02-03 09:55:00
11	3	1	Group	2026-12-03 19:00:00	2026-12-03 20:00:00
\.


--
-- TOC entry 5146 (class 0 OID 16908)
-- Dependencies: 238
-- Data for Name: Equipment; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public."Equipment" ("EquipmentId", "RoomId", "Name", "Category") FROM stdin;
1	1	Treadmill	Cardio
2	1	Dumbbells	Strength
3	1	Yoga Mat	Flexibility
4	2	Stationary Bike	Cardio
5	2	Bench Press	Strength
6	2	Medicine Ball	Functional Training
7	3	Rowing Machine	Cardio
8	3	Squat Rack	Strength
9	3	Foam Roller	Recovery
10	4	Elliptical Machine	Cardio
11	4	Resistance Bands	Flexibility
12	4	Kettlebells	Functional Training
13	5	Leg Press Machine	Strength
14	5	Balance Board	Functional Training
15	5	Massage Gun	Recovery
\.


--
-- TOC entry 5132 (class 0 OID 16782)
-- Dependencies: 224
-- Data for Name: FitnessGoals; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public."FitnessGoals" ("FitnessGoalId", "ProfileId", "FatPercentage", "Weight", "DateSet", "DateGoal") FROM stdin;
1	1	25.00	90.00	2026-02-01	2026-02-06
2	1	23.50	87.50	2026-02-06	2026-02-11
3	1	22.00	85.00	2026-02-11	2026-02-16
4	1	20.50	82.50	2026-02-16	2026-02-21
5	1	19.00	80.00	2026-02-21	2026-02-26
6	2	30.00	75.00	2026-02-01	2026-02-06
7	2	28.50	73.00	2026-02-06	2026-02-11
8	2	27.00	71.00	2026-02-11	2026-02-16
9	2	25.50	69.00	2026-02-16	2026-02-21
10	2	24.00	67.00	2026-02-21	2026-02-26
11	1	25.60	90.80	2026-12-05	2026-12-23
12	1	25.50	90.00	2026-12-05	2026-12-15
\.


--
-- TOC entry 5134 (class 0 OID 16800)
-- Dependencies: 226
-- Data for Name: HealthMetrics; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public."HealthMetrics" ("HealthMetricId", "ProfileId", "Date", "Weight", "Height", "HeartRate", "FatPercentage") FROM stdin;
1	1	2026-08-01	90.50	180.00	82	25.50
2	1	2026-09-01	88.20	180.00	79	24.00
3	1	2026-10-01	84.80	180.00	76	22.30
4	1	2026-11-01	83.10	180.00	73	21.00
5	1	2026-12-01	79.80	180.00	70	18.80
6	2	2026-08-01	75.80	165.00	85	30.50
7	2	2026-09-01	73.40	165.00	81	29.00
8	2	2026-10-01	70.80	165.00	78	26.80
9	2	2026-11-01	69.50	165.00	75	25.80
10	2	2026-12-01	66.70	165.00	72	23.70
11	1	2026-12-05	91.00	180.00	76	18.20
12	1	2026-12-05	91.00	180.00	82	25.50
\.


--
-- TOC entry 5148 (class 0 OID 16924)
-- Dependencies: 240
-- Data for Name: Issues; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public."Issues" ("IssueId", "ProfileId", "EquipmentId", "Issue", "Status") FROM stdin;
3	1	7	Rowing machine display is not working.	Resolved
4	3	11	Resistance bands show signs of tearing.	Open
5	3	15	Massage gun is not charging.	Resolved
1	1	1	Fixed	Resolved
2	2	5	Bench press has a loose adjustment pin.	Resolved
6	5	14	Problem with blancing	Open
\.


--
-- TOC entry 5139 (class 0 OID 16846)
-- Dependencies: 231
-- Data for Name: Magazines; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public."Magazines" ("MagazineId", "ReleaseDate", "Title", "Content", "SubscriptionId") FROM stdin;
1	2026-11-07	Building a Fitness Routine	Learn how to establish a consistent exercise routine and improve your overall fitness.	1
2	2026-11-14	Improving Cardiovascular Endurance	Discover exercises that improve cardiovascular endurance and physical performance.	1
3	2026-10-01	Balanced Nutrition	Explore the importance of proteins, carbohydrates, fats, vitamins and minerals.	2
4	2026-11-01	Healthy Meal Planning	Learn how to prepare balanced meals and develop sustainable eating habits.	2
5	2026-11-07	Introduction to Strength Training	Learn fundamental strength training exercises and proper lifting techniques.	3
6	2026-11-14	Progressive Overload	Understand how gradually increasing resistance can improve muscular strength.	3
7	2026-10-01	The Importance of Sleep	Discover how sleep supports physical recovery and mental well-being.	4
8	2026-11-01	Managing Everyday Stress	Explore practical techniques for managing stress and improving overall wellness.	4
9	2026-11-01	Setting Realistic Weight Goals	Learn how to establish sustainable and achievable weight management goals.	5
10	2026-11-15	Tracking Your Fitness Progress	Understand how weight and body composition measurements can help track progress.	5
11	2026-10-01	Yoga for Beginners	Learn basic yoga poses and breathing techniques.	6
12	2026-11-01	Improving Mobility and Flexibility	Discover stretching exercises that support flexibility and joint mobility.	6
\.


--
-- TOC entry 5144 (class 0 OID 16890)
-- Dependencies: 236
-- Data for Name: MemberClasses; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public."MemberClasses" ("ProfileId", "ClassId") FROM stdin;
1	5
1	7
2	4
2	6
2	8
2	10
2	11
1	11
\.


--
-- TOC entry 5130 (class 0 OID 16766)
-- Dependencies: 222
-- Data for Name: Profile; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public."Profile" ("ProfileId", "EmailAddress", "Gender", "DateOfBirth", "FirstName", "LastName", "AreaCode", "LocalNumber", "Role", "Password") FROM stdin;
2	sarah@example.com	F	1998-08-21	Sarah	Wilson	819	5550124	member	$2y$12$jOrIL2ydAW9ZNMPlnWIYQuaMHJ/6pBj58rDiTL7.7Tnpt/uVhOV0K
3	david@example.com	M	1995-03-12	David	Brown	416	5550125	trainer	$2y$12$ORHtVnPNCprrIoBz6QIc0.RAH05J9xc8LDvqt9..Yu7KVm4f3Qcue
4	emily@example.com	F	1997-06-18	Emily	Jones	514	5550126	trainer	$2y$12$vqfgJGpQqLzOeonx9MOIm.WYbBb4P/IueDjXAObD1UwGFGdwGPb1m
5	michael@example.com	M	1990-11-25	Michael	Taylor	613	5550127	administrator	$2y$12$ZQtQOFK/vonyaVQArJVvBe1f9RxeoRu.0hmcLnvYClKwQmgshu6py
1	john@example.com	M	2000-05-15	John	Smith	613	456-7892	member	$2y$12$tM/iwVKcyFUNbz3BfvePd.sw2Xj5iz.MkNT1YAcBLdDBv8HU7riCu
11	bob@john.ca	M	2008-12-24	Bob	John	123	456-7891	trainer	$2y$12$7LEmte1IySE3BJpL9mcCpuRtOn7s5qKXX4xMpapLcE5/YyZoE9cvO
\.


--
-- TOC entry 5137 (class 0 OID 16828)
-- Dependencies: 229
-- Data for Name: ProfileSubscription; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public."ProfileSubscription" ("ProfileId", "SubscriptionId") FROM stdin;
1	3
1	5
2	2
2	4
2	5
2	6
1	2
\.


--
-- TOC entry 5141 (class 0 OID 16859)
-- Dependencies: 233
-- Data for Name: Rooms; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public."Rooms" ("RoomId", "Capacity") FROM stdin;
1	15
2	20
3	25
4	30
5	50
\.


--
-- TOC entry 5136 (class 0 OID 16819)
-- Dependencies: 228
-- Data for Name: Subscription; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public."Subscription" ("SubscriptionId", "Category", "ReleaseFrequency") FROM stdin;
1	Fitness and Exercise	Weekly
2	Nutrition and Diet	Monthly
3	Strength Training	Weekly
4	Health and Wellness	Monthly
5	Weight Management	Biweekly
6	Yoga and Flexibility	Monthly
\.


--
-- TOC entry 5128 (class 0 OID 16638)
-- Dependencies: 220
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.migrations (id, migration, batch) FROM stdin;
5	2026_11_28_042213_create_profile_table	1
6	2026_11_28_131936_create_fitness_goals	1
7	2026_11_28_132435_create_health_metrics_table	1
8	2026_11_28_132436_create_subscription_table	1
9	2026_11_28_132437_create_profile_subscription_table	1
10	2026_11_28_132438_create_magazines_table	1
11	2026_11_28_132439_create_rooms_table	1
12	2026_11_28_132440_create_classes_table	1
13	2026_11_28_132441_create_member_classes_table	1
14	2026_11_28_132442_create_equipment_table	1
15	2026_11_28_132443_create_issues_table	1
16	2026_11_28_132444_create_billings_table	1
17	2026_11_28_141321_add_date_set_and_date_goal_to_fitness_goals_table	2
18	2026_11_28_141640_remove_date_from_fitness_goals_table	2
19	2026_11_28_142822_remove_role_from_fitness_goals	3
20	2026_11_28_145500_add_subscription_id_to_magazines_table	4
21	2026_11_28_170547_create_sessions_table	5
22	2026_11_29_012749_profile_with_password	6
23	2026_12_01_150944_update_member_classes_table	7
24	2026_12_01_152023_add_composite_primary_key_to_member_classes_table	8
\.


--
-- TOC entry 5151 (class 0 OID 16971)
-- Dependencies: 243
-- Data for Name: sessions; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.sessions (id, user_id, ip_address, user_agent, payload, last_activity) FROM stdin;
NwNjfweU7xezUVU9SFDHVBuwikurbHTaMzmAUSIK	\N	::1	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:161.0) Gecko/20100101 Firefox/161.0	eyJfZmxhc2giOnsibmV3IjpbXSwib2xkIjpbXX0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC9sb2NhbGhvc3RcL2hlYWx0aE1hbmFnZW1lbnRTeXN0ZW1cL3B1YmxpY1wvbG9naW4iLCJyb3V0ZSI6ImxvZ2luIn0sIl90b2tlbiI6InNwVkVmMW1GTHY4VDBzNURtejFYRExpczlXOGhLUHdJZ0czVTRPQTEifQ==	1796513165
fOUkyQJzVdweXoKC0CDAJHt8eqaFtGBJ4SqffPUg	\N	::1	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:161.0) Gecko/20100101 Firefox/161.0	eyJfZmxhc2giOnsibmV3IjpbXSwib2xkIjpbXX0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC9sb2NhbGhvc3RcL2hlYWx0aE1hbmFnZW1lbnRTeXN0ZW1cL3B1YmxpY1wvbG9naW4iLCJyb3V0ZSI6ImxvZ2luIn0sIl90b2tlbiI6InNPRDFhV0Rva3dBTmZJTjNaMXlhczhXck1xdllFMFB5bXhpZnVzN04ifQ==	1796513879
ByXN7aZKfEHiAAy2nFr7TpSVB1M8OKjhTE7wiQH9	\N	::1	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:161.0) Gecko/20100101 Firefox/161.0	eyJfZmxhc2giOnsibmV3IjpbXSwib2xkIjpbXX0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC9sb2NhbGhvc3RcL2hlYWx0aE1hbmFnZW1lbnRTeXN0ZW1cL3B1YmxpY1wvbG9naW4iLCJyb3V0ZSI6ImxvZ2luIn0sIl90b2tlbiI6ImZrSTh2SThLNzhRdks2TmFaaWowOTRnUnpjUFJFTG0wV0twZU9VajYifQ==	1796519189
EL0CBEJ7Gzr19eu5Wk6VdUFOBNgT4cy0k9lHOraq	\N	::1	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:161.0) Gecko/20100101 Firefox/161.0	eyJfZmxhc2giOnsibmV3IjpbXSwib2xkIjpbXX0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC9sb2NhbGhvc3RcL2hlYWx0aE1hbmFnZW1lbnRTeXN0ZW1cL3B1YmxpY1wvbG9naW4iLCJyb3V0ZSI6ImxvZ2luIn0sIl90b2tlbiI6IllMa1NydmRDcW1XTG16U3h2b1lna0wxREo1dDNzSlhVTVJXU0lLMVoifQ==	1796516182
0nj5iq4NMxnaHQHXncj0vrXaiTqLeIhokRGMf3eM	\N	::1	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:161.0) Gecko/20100101 Firefox/161.0	eyJfZmxhc2giOnsibmV3IjpbXSwib2xkIjpbXX0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC9sb2NhbGhvc3RcL2hlYWx0aE1hbmFnZW1lbnRTeXN0ZW1cL3B1YmxpY1wvYmlsbGluZ3MiLCJyb3V0ZSI6ImJpbGxpbmdzIn0sIl90b2tlbiI6IkZ1UWQxVnJhbDNYckg5YWNlREZOU3J1NTQ1eVU0UmhFSUN6ZEc1bEwiLCJyb2xlIjoiYWRtaW5pc3RyYXRvciIsInByb2ZpbGVJZCI6NX0=	1796519399
VRtQ0JGdtaA4GAXTavh5ZCYIwmbn4aQnZt2xCfwa	\N	::1	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:161.0) Gecko/20100101 Firefox/161.0	eyJfZmxhc2giOnsibmV3IjpbXSwib2xkIjpbXX0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC9sb2NhbGhvc3RcL2hlYWx0aE1hbmFnZW1lbnRTeXN0ZW1cL3B1YmxpY1wvbG9naW4iLCJyb3V0ZSI6ImxvZ2luIn0sIl90b2tlbiI6ImRRZzl3RWhOcGZBNTd4SHNOUnhBN3VqOVVWUU82c0E0eUJ4N1g5VloiLCJyb2xlIjoibWVtYmVyIiwicHJvZmlsZUlkIjoxfQ==	1796519381
\.


--
-- TOC entry 5168 (class 0 OID 0)
-- Dependencies: 241
-- Name: Billings_BillingId_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public."Billings_BillingId_seq"', 7, true);


--
-- TOC entry 5169 (class 0 OID 0)
-- Dependencies: 234
-- Name: Classes_ClassId_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public."Classes_ClassId_seq"', 11, true);


--
-- TOC entry 5170 (class 0 OID 0)
-- Dependencies: 237
-- Name: Equipment_EquipmentId_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public."Equipment_EquipmentId_seq"', 15, true);


--
-- TOC entry 5171 (class 0 OID 0)
-- Dependencies: 223
-- Name: FitnessGoals_FitnessGoalId_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public."FitnessGoals_FitnessGoalId_seq"', 12, true);


--
-- TOC entry 5172 (class 0 OID 0)
-- Dependencies: 225
-- Name: HealthMetrics_HealthMetricId_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public."HealthMetrics_HealthMetricId_seq"', 12, true);


--
-- TOC entry 5173 (class 0 OID 0)
-- Dependencies: 239
-- Name: Issues_IssueId_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public."Issues_IssueId_seq"', 6, true);


--
-- TOC entry 5174 (class 0 OID 0)
-- Dependencies: 230
-- Name: Magazines_MagazineId_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public."Magazines_MagazineId_seq"', 12, true);


--
-- TOC entry 5175 (class 0 OID 0)
-- Dependencies: 221
-- Name: Profile_ProfileId_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public."Profile_ProfileId_seq"', 11, true);


--
-- TOC entry 5176 (class 0 OID 0)
-- Dependencies: 232
-- Name: Rooms_RoomId_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public."Rooms_RoomId_seq"', 5, true);


--
-- TOC entry 5177 (class 0 OID 0)
-- Dependencies: 227
-- Name: Subscription_SubscriptionId_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public."Subscription_SubscriptionId_seq"', 6, true);


--
-- TOC entry 5178 (class 0 OID 0)
-- Dependencies: 219
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.migrations_id_seq', 24, true);


--
-- TOC entry 4960 (class 2606 OID 16959)
-- Name: Billings Billings_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."Billings"
    ADD CONSTRAINT "Billings_pkey" PRIMARY KEY ("BillingId");


--
-- TOC entry 4952 (class 2606 OID 16879)
-- Name: Classes Classes_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."Classes"
    ADD CONSTRAINT "Classes_pkey" PRIMARY KEY ("ClassId");


--
-- TOC entry 4956 (class 2606 OID 16917)
-- Name: Equipment Equipment_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."Equipment"
    ADD CONSTRAINT "Equipment_pkey" PRIMARY KEY ("EquipmentId");


--
-- TOC entry 4939 (class 2606 OID 16793)
-- Name: FitnessGoals FitnessGoals_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."FitnessGoals"
    ADD CONSTRAINT "FitnessGoals_pkey" PRIMARY KEY ("FitnessGoalId");


--
-- TOC entry 4941 (class 2606 OID 16812)
-- Name: HealthMetrics HealthMetrics_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."HealthMetrics"
    ADD CONSTRAINT "HealthMetrics_pkey" PRIMARY KEY ("HealthMetricId");


--
-- TOC entry 4958 (class 2606 OID 16936)
-- Name: Issues Issues_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."Issues"
    ADD CONSTRAINT "Issues_pkey" PRIMARY KEY ("IssueId");


--
-- TOC entry 4948 (class 2606 OID 16857)
-- Name: Magazines Magazines_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."Magazines"
    ADD CONSTRAINT "Magazines_pkey" PRIMARY KEY ("MagazineId");


--
-- TOC entry 4954 (class 2606 OID 24812)
-- Name: MemberClasses MemberClasses_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."MemberClasses"
    ADD CONSTRAINT "MemberClasses_pkey" PRIMARY KEY ("ProfileId", "ClassId");


--
-- TOC entry 4946 (class 2606 OID 16834)
-- Name: ProfileSubscription ProfileSubscription_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."ProfileSubscription"
    ADD CONSTRAINT "ProfileSubscription_pkey" PRIMARY KEY ("ProfileId", "SubscriptionId");


--
-- TOC entry 4937 (class 2606 OID 16780)
-- Name: Profile Profile_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."Profile"
    ADD CONSTRAINT "Profile_pkey" PRIMARY KEY ("ProfileId");


--
-- TOC entry 4950 (class 2606 OID 16866)
-- Name: Rooms Rooms_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."Rooms"
    ADD CONSTRAINT "Rooms_pkey" PRIMARY KEY ("RoomId");


--
-- TOC entry 4943 (class 2606 OID 16827)
-- Name: Subscription Subscription_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."Subscription"
    ADD CONSTRAINT "Subscription_pkey" PRIMARY KEY ("SubscriptionId");


--
-- TOC entry 4935 (class 2606 OID 16646)
-- Name: migrations migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT migrations_pkey PRIMARY KEY (id);


--
-- TOC entry 4963 (class 2606 OID 16980)
-- Name: sessions sessions_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.sessions
    ADD CONSTRAINT sessions_pkey PRIMARY KEY (id);


--
-- TOC entry 4944 (class 1259 OID 24817)
-- Name: idx_subscriptions_category; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_subscriptions_category ON public."Subscription" USING btree ("Category");


--
-- TOC entry 4961 (class 1259 OID 16982)
-- Name: sessions_last_activity_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX sessions_last_activity_index ON public.sessions USING btree (last_activity);


--
-- TOC entry 4964 (class 1259 OID 16981)
-- Name: sessions_user_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX sessions_user_id_index ON public.sessions USING btree (user_id);


--
-- TOC entry 4978 (class 2620 OID 24871)
-- Name: Billings set_billing_warning; Type: TRIGGER; Schema: public; Owner: postgres
--

CREATE TRIGGER set_billing_warning AFTER INSERT OR UPDATE ON public."Billings" FOR EACH ROW EXECUTE FUNCTION public.generate_billings_warning();


--
-- TOC entry 4977 (class 2606 OID 16960)
-- Name: Billings billings_profileid_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."Billings"
    ADD CONSTRAINT billings_profileid_foreign FOREIGN KEY ("ProfileId") REFERENCES public."Profile"("ProfileId");


--
-- TOC entry 4970 (class 2606 OID 16885)
-- Name: Classes classes_roomid_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."Classes"
    ADD CONSTRAINT classes_roomid_foreign FOREIGN KEY ("RoomId") REFERENCES public."Rooms"("RoomId");


--
-- TOC entry 4971 (class 2606 OID 16880)
-- Name: Classes classes_trainerid_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."Classes"
    ADD CONSTRAINT classes_trainerid_foreign FOREIGN KEY ("TrainerId") REFERENCES public."Profile"("ProfileId");


--
-- TOC entry 4974 (class 2606 OID 16918)
-- Name: Equipment equipment_roomid_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."Equipment"
    ADD CONSTRAINT equipment_roomid_foreign FOREIGN KEY ("RoomId") REFERENCES public."Rooms"("RoomId");


--
-- TOC entry 4965 (class 2606 OID 16794)
-- Name: FitnessGoals fitnessgoals_profileid_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."FitnessGoals"
    ADD CONSTRAINT fitnessgoals_profileid_foreign FOREIGN KEY ("ProfileId") REFERENCES public."Profile"("ProfileId");


--
-- TOC entry 4966 (class 2606 OID 16813)
-- Name: HealthMetrics healthmetrics_profileid_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."HealthMetrics"
    ADD CONSTRAINT healthmetrics_profileid_foreign FOREIGN KEY ("ProfileId") REFERENCES public."Profile"("ProfileId");


--
-- TOC entry 4975 (class 2606 OID 16942)
-- Name: Issues issues_equipmentid_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."Issues"
    ADD CONSTRAINT issues_equipmentid_foreign FOREIGN KEY ("EquipmentId") REFERENCES public."Equipment"("EquipmentId");


--
-- TOC entry 4976 (class 2606 OID 16937)
-- Name: Issues issues_profileid_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."Issues"
    ADD CONSTRAINT issues_profileid_foreign FOREIGN KEY ("ProfileId") REFERENCES public."Profile"("ProfileId");


--
-- TOC entry 4969 (class 2606 OID 16966)
-- Name: Magazines magazines_subscriptionid_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."Magazines"
    ADD CONSTRAINT magazines_subscriptionid_foreign FOREIGN KEY ("SubscriptionId") REFERENCES public."Subscription"("SubscriptionId");


--
-- TOC entry 4972 (class 2606 OID 16902)
-- Name: MemberClasses memberclasses_classid_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."MemberClasses"
    ADD CONSTRAINT memberclasses_classid_foreign FOREIGN KEY ("ClassId") REFERENCES public."Classes"("ClassId");


--
-- TOC entry 4973 (class 2606 OID 16897)
-- Name: MemberClasses memberclasses_profileid_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."MemberClasses"
    ADD CONSTRAINT memberclasses_profileid_foreign FOREIGN KEY ("ProfileId") REFERENCES public."Profile"("ProfileId");


--
-- TOC entry 4967 (class 2606 OID 16835)
-- Name: ProfileSubscription profilesubscription_profileid_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."ProfileSubscription"
    ADD CONSTRAINT profilesubscription_profileid_foreign FOREIGN KEY ("ProfileId") REFERENCES public."Profile"("ProfileId");


--
-- TOC entry 4968 (class 2606 OID 16840)
-- Name: ProfileSubscription profilesubscription_subscriptionid_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."ProfileSubscription"
    ADD CONSTRAINT profilesubscription_subscriptionid_foreign FOREIGN KEY ("SubscriptionId") REFERENCES public."Subscription"("SubscriptionId");


-- Completed on 2026-12-05 20:13:52

--
-- PostgreSQL database dump complete
--

\unrestrict Bg5OBJ8bZ3IZILw4iYeFJiXbir9FowlIhQpC62vIqNy8e2DyiYfjVaxBQwLVFvt

