<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Firebase\Factory;
use Kreait\Firebase\ServiceAccount;
use Kreait\Firebase\Auth;
use Kreait\Firebase\Exception\FirebaseException;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use DateTime;
use Exception;
use  PDF;
use ZipArchive;
use App\Traits\TranslateTrait;
use Error;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging;

class HomeController extends FirebaseController
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */

    public function index(Request $request)
    {
        $search = $request->search;
        $users = app('firebase.firestore')->database()->collection('users');
        if (!empty($search)) {
            $users = $users->where('name', '=', $search);
        }
        $users = $users->documents();
        return view('home', compact('users'));
    }

    public function addCasting()
    {
        $cites = ["אביאל", "אביבים", "אביגדור", "אביחיל", "אביטל", "אביעזר", "אבן מנחם", "אבן ספיר", "אבני איתן", "אבני חפץ", "אבנת", "אדורה", "אדירים", "אדמית", "אדרת", "אודים", "אודם", "אוהד", "אומץ", "אופקים", "אור הנר", "אור יהודה", "אור עקיבא", "אורה", "אורות", "אורטל", "אורים", "אושה", "אחוזם", "אחיה", "אחיהוד", "אחיטוב", "אחיסמך", "אחיעזר", "איבי הנחל", "אייל", "איילת השחר", "אילון", "אילות", "אילניה", "אילת", "איתמר", "איתן", "אל-רום", "אלומות", "אלון", "אלון מורה", "אלון שבות", "אלוני אבא", "אלוני הבשן", "אלונים", "אליעד", "אליפז", "אליפלט", "אלישיב", "אלישמע", "אלמגור", "אלמוג", "אלמוג", "אלעד", "אלעזר", "אלקוש", "אמונים", "אמירים", "אמנון", "אמציה", "אניעם", "אפיק", "אפיקים", "אפק", "ארבל", "ארגמן", "ארגמן", "ארז", "אריאל", "אש קודש", "אשבול", "אשבל", "אשדוד", "אשדות יעקב איחוד", "אשדות יעקב מאוחד", "אשכולות", "אשקלון", "אשתאול", "באר טוביה", "באר מילכה", "באר שבע", "בארות יצחק", "בארותיים", "בארי", "בוסתן הגליל", "בורגתה", "בחן", "בטחה", "ביצרון", "בית אורן", "בית אלעזרי", "בית אלפא", "בית גוברין", "בית גמליאל", "בית הגדי", "בית הלוי", "בית הלל", "בית העמק", "בית הערבה", "בית הערבה", "בית השיטה", "בית זייד", "בית זית", "בית זרע", "בית חגי", "בית חורון", "בית חלקיה", "בית חנן", "בית חנניה", "בית חרות", "בית יהושע", "בית יוסף", "בית ינאי", "בית יצחק", "בית יתיר", "בית יתיר", "בית לחם הגלילית", "בית מאיר", "בית נחמיה", "בית ניר", "בית נקופה", "בית עובד", "בית עוזיאל", "בית עזרא", "בית עריף", "בית קמה", "בית קשת", "בית רימון", "בית שאן", "בית שמש", "בית שערים", "בית שקמה", "ביתן אהרן", "ביתר עילית", "בלפוריה", "בן זכאי", "בן עמי", "בן שמן", "בני ברק", "בני דרום", "בני דרור", "בני עטרות", "בני ציון", "בני ראם", "בניה", "בצרה", "בצת", "בקוע", "בקעות", "בקעות", "בר גיורא", "ברוכין", "ברור חיל", "ברוש", "ברכיה", "ברעם", "ברק", "ברקאי", "ברקן", "ברקת", "בת ים", "בת עין", "בת שלמה", "גאולי תימן", "גאולים", "גאליה", "גבולות", "גבים", "גבע", "גבע בנימין", "גבע כרמל", "גבעולים", "גבעון החדשה", "גבעות", "גבעת ברנר", "גבעת הראל", "גבעת השלושה", "גבעת חיים יחוד", "גבעת חיים מאוחד", "גבעת חן", "גבעת יואב", "גבעת יערים", "גבעת ישעיהו", "גבעת כח", "גבעת נילי", "גבעת עוז", "גבעת שמואל", "גבעת שפירא", "גבעתי", "גבעתיים", "גברעם", "גבת", "גבתון", "גדות", "גדיש", "גונן", "גורן", "גזית", "גזר", "גיאה", "גילת", "גינוסר", "גיתית", "גיתית", "גלאון", "גלגל", "גלגל", "גליל ים", "גלעד", "גמזו", "גן הדרום", "גן השומרון", "גן חיים", "גן יאשיה", "גן שורק", "גן שמואל", "גנות", "גני יוחנן", "גני עם", "גניגר", "גנתון", "געש", "געתון", "גפן", "גרופית", "גשור", "גשר", "גשר הזיו", "גת", "גת רימון", "דבורה", "דביר", "דברת", "דגניה א", "דגניה ב", "דובב", "דולב", "דור", "דורות", "דימונה", "דישון", "דליה", "דלתון", "דן", "דפנה", "דקל", "האון", "הבונים", "הגושרים", "הדר עם", "הוד השרון", "הודיה", "הזורע", "הזורעים", "החותרים", "היוגב", "המעפיל", "הסוללים", "העוגן", "הר ברכה", "הר גילה", "הראל", "הרדוף", "הרצליה", "ורד יריחו", "ורד יריחו", "זבדיאל", "זוהר", "זיקים", "זיתן", "זכריה", "זמרת", "זנוח", "זרועה", "זרחיה", "זרעית", "חבצלת השרון", "חגור", "חדיד", "חדרה", "חוגלה", "חולדה", "חולון", "חולית", "חולתה", "חוסן", "חוקוק", "חורשים", "חזון", "חיבת ציון", "חיננית", "חיפה", "חלמיש", "חלץ", "חמד", "חמדיה", "חמדת", "חמרה", "חמרה", "חניאל", "חניתה", "חנתון", "חפץ חיים", "חפציבה", "חצב", "חצבה", "חצור אשדוד", "חצרים", "חרב לאת", "חרות", "חרמש", "חרשה", "חשמונאים", "טבריה", "טירת יהודה", "טירת כרמל", "טירת צבי", "טל מנשה‎", "טל שחר", "טללים", "טלמון", "טנא עומרים", "טפחות", "יבול", "יבנה", "יגור", "יגל", "יד השמונה", "יד חנה", "יד מרדכי", "יד נתן", "יד רמבם", "יהוד-מונוסון", "יהל", "יובל", "יודפת", "יונתן", "יושיביה", "יזרעאל", "יחד", "יחיעם", "יטבתה", "ייטב", "ייטב", "יכיני", "ינוב", "ינון", "יסודות", "יסעור", "יעד", "יערה", "יפית", "יפית", "יפעת", "יפתח", "יצהר", "יציץ", "יקום", "יקיר", "יקנעם", "יראון", "ירדנה", "ירושלים", "ירחיב", "ירקונה", "ישע", "ישעי", "ישרש", "יתד", "כברי", "כוכב השחר", "כוכב יעקב", "כוכב מיכאל", "כחל", "כיסופים", "כישור", "כמהין", "כנף", "כסלון", "כפר אביב", "כפר אדומים", "כפר אוריה", "כפר אחים", "כפר אלדד", "כפר ביאליק", "כפר בילו", "כפר בלום", "כפר בן נון", "כפר ברוך", "כפר גדעון", "כפר גליקסון", "כפר גלעדי", "כפר דניאל", "כפר האורנים", "כפר החורש", "כפר המכבי", "כפר הנגיד", "כפר הנשיא", "כפר הס", "כפר הראה", "כפר הריף", "כפר ויתקין", "כפר ורבורג", "כפר זיתים", "כפר חושן", "כפר חיטים", "כפר חיים", "כפר חסידים", "כפר חרוב", "כפר טרומן", "כפר ידידיה", "כפר יהושע", "כפר יחזקאל", "כפר יעבץ", "כפר מונש", "כפר מימון", "כפר מלל", "כפר מנחם", "כפר מסריק", "כפר מעש", "כפר מרדכי", "כפר נטר", "כפר סאלד", "כפר סבא", "כפר סירקין", "כפר עזה", "כפר עציון", "כפר עציון", "כפר פינס", "כפר קיש", "כפר רופין", "כפר רות", "כפר שמאי", "כפר שמואל", "כפר תפוח", "כרם בן זמרה", "כרם מהרל", "כרם שלום", "כרמי צור", "כרמיאל", "כרמיה", "כרמים", "כרמל", "כרמל", "לביא", "להב", "להבות הבשן", "להבות חביבה", "לוד", "לוזית", "לוחמי הגטאות", "לוטם", "לוטן", "ליבנה", "לימן", "לכיש", "לפידות", "מאור", "מבוא ביתר", "מבוא דותן", "מבוא חורון", "מבוא חמה", "מבואות יריחו", "מבטחים", "מבקיעים", "מגדים", "מגדל העמק", "מגדל עוז", "מגדל עוז", "מגדלים", "מגידו", "מגל", "מגן", "מגן שאול", "מגרון", "מגשימים", "מדרך עוז", "מודיעין-מכבים-רעות", "מודיעין עילית", "מורן", "מזור", "מזרע", "מחולה", "מחולה", "מחניים", "מחסיה", "מטע", "מי עמי", "מיטב", "מיצד", "מיצר", "מירב", "מירון", "מישר", "מכורה", "מכורה", "מכמורת", "מלאה", "מלילות", "מלכיה", "מנוחה", "מנות", "מנרה", "מסדה", "מסילות", "מסילת ציון", "מסלול", "מעברות", "מעגן", "מעגן מיכאל", "מעוז חיים", "מעון", "מעון", "מעונה", "מעיין ברוך", "מעיין צבי", "מעלה אדומים", "מעלה גלבוע", "מעלה גמלא", "מעלה החמישה", "מעלה חבר", "מעלה לבונה", "מעלה מכמש", "מעלה עמוס", "מעלה שומרון", "מעלות-תרשיחא", "מענית", "מפלסים", "מצובה", "מצליח", "מצפה אביגיל", "מצפה דני", "מצפה חגית‎", "מצפה יריחו‎‎", "מצפה כרמים‎‎", "מצפה עשהאל", "מצפה שלם‎‎", "מצפה שלם", "מצר", "מרגליות", "מרום גולן", "מרחביה", "משאבי שדה", "משגב דב", "משגב עם", "משואה", "משואה", "משואות יצחק", "משכיות", "משמר איילון", "משמר הירדן", "משמר הנגב", "משמר העמק", "משמר השבעה", "משמר השרון", "משמרות", "משמרת", "משען", "מתתיהו", "נאות גולן", "נאות הכיכר", "נאות מרדכי", "נאות סמדר", "נבטים", "נגבה", "נגוהות", "נהורה", "נהלל", "נהריה", "נוב", "נוגה", "נווה אור", "נווה אטיב", "נווה אילן", "נווה איתן", "נווה ארז", "נווה דניאל", "נווה חריף", "נווה ים", "נווה ימין", "נווה ירק", "נווה מבטח", "נווה מיכאל", "נועם", "נופי נחמיה", "נופי פרת", "נופים", "נוקדים", "נורדיה", "נחושה", "נחל עוז", "נחלה", "נחליאל", "נחלים", "נחם", "נחשולים", "נחשון", "נחשונים", "נטועה", "נטור", "נטעים", "נילי", "ניצני עוז", "ניצנים", "ניר אליהו", "ניר בנים", "ניר גלים", "ניר דוד", "ניר חן", "ניר יצחק", "ניר ישראל", "ניר משה", "ניר עוז", "ניר עם", "ניר עציון", "ניר עקיבא", "ניר צבי", "נירים", "נס הרים", "נס ציונה", "נעלה‎‎", "נעמי", "נעמי", "נען", "נערן", "נערן", "נצר סרני", "נצרת עילית", "נריה", "נשר", "נתיב הגדוד", "נתיב הגדוד", "נתיב הלה", "נתיב העשרה", "נתיב השיירה", "נתיבות", "נתניה", "סאסא", "סגולה", "סוסיא", "סופה", "סלעית", "סלעית", "סמר", "סנסנה", "סעד", "סער", "סתריה", "עבדון", "עברון", "עגור", "עדי עד", "עדנים", "עוזה", "עולש", "עופר", "עוצם", "עזריאל", "עזריה", "עזריקם", "עטרת", "עידן", "עין אילה", "עין גב", "עין גדי", "עין דור", "עין הבשור", "עין החורש", "עין המפרץ", "עין הנציב", "עין השופט", "עין השלושה", "עין ורד", "עין זיוון", "עין חצבה", "עין חרוד איחוד", "עין חרוד מאוחד", "עין יהב", "עין יעקב", "עין כרמל", "עין עירון", "עין צורים", "עין שמר", "עין שריד", "עין תמר", "עינב", "עינת", "עכו", "עלומים", "עלי", "עלי זהב", "עלמה", "עלמון", "עמונה", "עמינדב", "עמיעד", "עמיעוז", "עמיקם", "עמיר", "עמקה", "עפולה", "עפרה", "עץ אפרים", "ערד", "ערוגות", "עתניאל", "פארן", "פדואל", "פדויים", "פדיה", "פורת", "פטיש", "פלך", "פלמחים", "פני קדם", "פסגות", "פעמי תשז", "פצאל", "פצאל", "פקיעין החדשה", "פרוד", "פרזון", "פרי גן", "פתח תקווה", "פתחיה", "צאלים", "צבעון", "צובה", "צופים", "צופית", "צופר", "צור משה", "צור נתן", "צוריאל", "ציפורי", "צלפון", "צפריה", "צפרירים", "צפת", "צרופה", "צרעה", "קבוצת יבנה", "קבוצת כנרת", "קבוצת שילר", "קדמת צבי", "קדר", "קדרון", "קדרים", "קוממיות", "קטורה", "קידה", "קלחים", "קליה", "קליה", "קריית אונו", "קריית אתא", "קריית ביאליק", "קריית גת", "קריית ים", "קריית מוצקין", "קריית מלאכי", "קריית נטפים", "קריית ענבים", "קריית שמונה", "קשת", "ראש הנקרה", "ראש העין", "ראש צורים", "ראש צורים", "ראשון לציון", "רבבה", "רבדים", "רביבים", "רביד", "רגבה", "רגבים", "רווחה", "רוויה", "רוחמה", "רועי", "רועי", "רותם", "רחוב", "רחובות", "רחלים", "ריחן", "ריחן", "רימונים", "רינתיה", "רם און", "רמות", "רמות מאיר", "רמות מנשה", "רמות נפתלי", "רמלה", "רמת גן", "רמת דוד", "רמת הכובש", "רמת השופט", "רמת השרון", "רמת יוחנן", "רמת מגשימים", "רמת צבי", "רמת רזיאל", "רמת רחל", "רנן", "רעים", "רעננה", "רשפון", "רשפים", "שאר ישוב", "שבות רחל", "שבי ציון", "שבי שומרון", "שדה אילן", "שדה אליהו", "שדה אליעזר", "שדה בוקר", "שדה דוד", "שדה ורבורג", "שדה יואב", "שדה יעקב", "שדה יצחק", "שדה משה", "שדה נחום", "שדה נחמיה", "שדה ניצן", "שדה עוזיהו", "שדה צבי", "שדות ים", "שדות מיכה", "שדי אברהם", "שדי חמד", "שדי תרומות", "שדמה", "שדמות דבורה", "שדמות מחולה", "שדמות מחולה", "שדרות", "שואבה", "שובה", "שובל", "שומרה", "שומריה", "שוקדה", "שורש", "שזור", "שחר", "שיבולים", "שילה", "שילת", "שלווה", "שלוחות", "שמיר", "שמעה", "שמרת", "שניר", "שעל", "שעלבים", "שער אפרים", "שער הגולן", "שער העמקים", "שערי תקווה", "שפיים", "שפיר", "שפר", "שקד", "שקף", "שרונה", "שריד", "שרשרת", "שתולה", "שתולים", "תאשור", "תדהר", "תובל", "תומר", "תומר", "תימורים", "תירוש", "תל אביב-יפו", "תל יוסף", "תל יצחק", "תל עדשים", "תל קציר", "תלם", "תלמי אליהו", "תלמי אלעזר", "תלמי בילו", "תלמי יוסף", "תלמי יחיאל", "תלמי יפה", "תלמים", "תנובות", "תעוז", "תפרח", "תקומה", "תקוע", "תרום"];
        $accepted_user = app('firebase.firestore')->database()->collection('users')->where('status', '=', 'accepted')->documents();
        $groups = $this->getGroups();
        $groups = json_decode(json_encode($groups), true)['original'];
        return view('casting.add_casting', compact('cites', 'groups', 'accepted_user'));
    }

    public function casting()
    {
        try {
            $events = app('firebase.firestore')->database()->collection('events')->documents();
            $event_array = [];
            foreach ($events as $key => $event) {
                $date = date('d.m.Y', strtotime('+1 hours', $event['date']));
                $date1 = new DateTime($date);
                $date2 = new DateTime();
                $interval = $date1->diff($date2);
                if ($interval->y < 1 && $interval->m < 1) {
                    array_push($event_array, $event->data());
                }
            }
            $events = $event_array;
            return view('casting.casting', compact('events'));
        } catch (\Exception $e) {
            return $e;
        }
    }

    public function castingFilter(Request $request)
    {
        $status = $request->status;
        try {
            $conditionParams = [];
            $tempParams['column'] = 'status';
            $tempParams['value'] = $status;
            $tempParams['condition'] = '=';
            $conditionParams[] = $tempParams;
            $events = self::Model('events', true, $conditionParams);
            $event_array = [];
            foreach ($events as $key => $event) {
                $date = date('d.m.Y', strtotime('+1 hours', $event['date']));
                $date1 = new DateTime($date);
                $date2 = new DateTime();
                $interval = $date1->diff($date2);
                if ($interval->y < 1 && $interval->m < 1) {
                    array_push($event_array, $event);
                }
            }
            $events = $event_array;
            $data = view('casting.events', compact('events'))->render();
            $response['success'] = true;
            $response['message'] = 'Filter applied successfully!';
            $response['data'] = $data;
            return response()->json($response);
        } catch (\Exception $e) {
            return $e;
        }
    }

    public function userAvailables()
    {
        $today_date = date('d-m-y');
        $usersAvalibility = app('firebase.firestore')->database()->collection('usersAvalibility')->documents();
        $users_id_array = array();
        $k = 0;

        foreach ($usersAvalibility as $key => $userAvalibility) {
            $user_key = array_search($today_date, $userAvalibility['dates']);
            if ($user_key !== false) {
                $k++;
                $users_id_array[$k] = (string) $userAvalibility["user_id"];
            }
        }

        if (!empty($users_id_array)) {

            $users_available = app('firebase.firestore')->database()->collection('users')->where('id', 'in', $users_id_array)->documents();
        } else {
            $users_available = array();
        }
        return view('users.availibility', compact('users_available'));
    }

    public function coupons()
    {
        $coupons = app('firebase.firestore')->database()->collection('coupons')->documents();
        return view('coupon', compact('coupons'));
    }

    public function groups()
    {
        $groups = $this->getGroups();
        $groups = json_decode(json_encode($groups), true)['original'];
        $users = $this->getUsers();
        $users = json_decode(json_encode($users), true)['original'];
        return view('groups.groups', compact('groups', 'users'));
    }

    public function data()
    {
        $events = [];
        $joined_user = [];
        $events = app('firebase.firestore')->database()->collection('events')->documents();
        $joined_user = app('firebase.firestore')->database()->collection('users')->where('status', '=', 'accepted')->documents();
        $payment_users = array();
        $paid_users = array();
        $i = 1;

        foreach ($events as $event) {
            $event_id = $event['event_id'];
            $event_name = $event['name'];
            $event_date = $event['date'];
            // ->where('isPaid', '=', FALSE)
            $usersFromEvent  = app('firebase.firestore')->database()->collection('events/' . $event_id . '/users')->documents();
            foreach ($usersFromEvent as $key => $userFromEvent) {
                $payment_type = explode("_", $userFromEvent['paymentType']);
                $dob =  date('Y-m-d', $userFromEvent['birth']);
                $event_date_changed =  date('Y-m-d', $event_date);
                $date = new DateTime($dob);
                $now = new DateTime();
                $interval = $now->diff($date);
                if (!isset($userFromEvent['isPaid']) || $userFromEvent['isPaid'] == FALSE) {
                    $payment_users[$key]['name'] = $userFromEvent['name'];
                    $payment_users[$key]['years'] = $interval->y;
                    $payment_users[$key]['event_name'] = $event_name;
                    $payment_users[$key]['event_date'] = $event_date_changed;
                    $payment_users[$key]['img'] = $userFromEvent['imageUrl'];
                    $payment_users[$key]['dob'] = $dob;
                    $payment_users[$key]['city'] = $userFromEvent['city'];
                    $payment_users[$key]['height'] = $userFromEvent['height'];
                    $payment_users[$key]['gender'] = $userFromEvent['gender'];
                    $payment_users[$key]['shirt'] = $userFromEvent['shirt'];
                    $payment_users[$key]['short'] = $userFromEvent['short'];
                    $payment_users[$key]['shose'] = $userFromEvent['shose'];
                    $payment_users[$key]['custom_name'] = $userFromEvent['custom_name'];
                    $payment_users[$key]['user_id'] = $userFromEvent['id'];
                    $payment_users[$key]['event_id'] = $event_id;
                    $payment_users[$key]['paymentType'] = (isset($payment_type[1])) ? $payment_type[1] : '';
                    $payment_users[$key]['price'] = isset($userFromEvent['price']) ? $userFromEvent['price'] : 0;
                    $payment_users[$key]['phone'] = $userFromEvent['phone'];
                } elseif ($userFromEvent['isPaid'] == TRUE) {
                    $paid_users[$key]['name'] = $userFromEvent['name'];
                    $paid_users[$key]['event_name'] = $event_name;
                    $paid_users[$key]['event_date'] = $event_date_changed;
                    $paid_users[$key]['years'] = $interval->y;
                    $paid_users[$key]['img'] = $userFromEvent['imageUrl'];
                    $paid_users[$key]['dob'] = $dob;
                    $paid_users[$key]['city'] = $userFromEvent['city'];
                    $paid_users[$key]['height'] = $userFromEvent['height'];
                    $paid_users[$key]['gender'] = $userFromEvent['gender'];
                    $paid_users[$key]['shirt'] = $userFromEvent['shirt'];
                    $paid_users[$key]['short'] = $userFromEvent['short'];
                    $paid_users[$key]['shose'] = $userFromEvent['shose'];
                    $paid_users[$key]['custom_name'] = $userFromEvent['custom_name'];
                    $paid_users[$key]['user_id'] = $userFromEvent['id'];
                    $paid_users[$key]['phone'] = $userFromEvent['phone'];
                    $paid_users[$key]['event_id'] = $event_id;
                    $paid_users[$key]['paymentType'] = (isset($payment_type[1])) ? $payment_type[1] : '';
                }
            }
        }
        return view('users.users_list', compact('joined_user', 'payment_users', 'paid_users'));
    }

    public function search(Request $request)
    {
        $type = $request->type;
        $search = $request->search;
        if ($type == 'accepted') {
            $joined_user = app('firebase.firestore')->database()->collection('users')->where('status', '=', 'accepted');
            if (isset($search) && !empty($search)) {
                $joined_user = $joined_user->where('name', '=', $search);
            }
            $joined_user = $joined_user->documents();
            $data = view('users.types.acceptedUsers', compact('joined_user'))->render();
            $response['success'] = true;
            $response['message'] = 'Search Data';
            $response['data'] = $data;
            return response()->json($response);
        } else {
            $events = app('firebase.firestore')->database()->collection('events')->documents();
            if ($type == 'paid') {
                $i = 1;
                $paid_users = [];
                foreach ($events as $event) {
                    $event_id = $event['event_id'];
                    $event_name = $event['name'];
                    $event_date = $event['date'];
                    // ->where('isPaid', '=', FALSE)
                    $usersFromEvent  = app('firebase.firestore')->database()->collection('events/' . $event_id . '/users');
                    if (isset($search) && !empty($search)) {
                        $usersFromEvent = $usersFromEvent->where('name', '=', $search);
                    }
                    $usersFromEvent = $usersFromEvent->documents();
                    foreach ($usersFromEvent as $key => $userFromEvent) {
                        $payment_type = explode("_", $userFromEvent['paymentType']);
                        $dob =  date('Y-m-d', $userFromEvent['birth']);
                        $event_date_changed =  date('Y-m-d', $event_date);
                        $date = new DateTime($dob);
                        $now = new DateTime();
                        $interval = $now->diff($date);
                        if (isset($userFromEvent['isPaid']) && $userFromEvent['isPaid'] == TRUE) {
                            $paid_users[$key]['name'] = $userFromEvent['name'];
                            $paid_users[$key]['event_name'] = $event_name;
                            $paid_users[$key]['event_date'] = $event_date_changed;
                            $paid_users[$key]['years'] = $interval->y;
                            $paid_users[$key]['img'] = $userFromEvent['imageUrl'];
                            $paid_users[$key]['dob'] = $dob;
                            $paid_users[$key]['city'] = $userFromEvent['city'];
                            $paid_users[$key]['height'] = $userFromEvent['height'];
                            $paid_users[$key]['gender'] = $userFromEvent['gender'];
                            $paid_users[$key]['shirt'] = $userFromEvent['shirt'];
                            $paid_users[$key]['short'] = $userFromEvent['short'];
                            $paid_users[$key]['shose'] = $userFromEvent['shose'];
                            $paid_users[$key]['custom_name'] = $userFromEvent['custom_name'];
                            $paid_users[$key]['user_id'] = $userFromEvent['id'];
                            $paid_users[$key]['phone'] = $userFromEvent['phone'];
                            $paid_users[$key]['event_id'] = $event_id;
                            $paid_users[$key]['paymentType'] = (isset($payment_type[1])) ? $payment_type[1] : '';
                        }
                    }
                }
                $data = view('users.types.paidUsers', compact('paid_users'))->render();
                $response['success'] = true;
                $response['message'] = 'Search Data';
                $response['data'] = $data;
                return response()->json($response);
            } else {
                $i = 1;
                $payment_users = [];
                foreach ($events as $event) {
                    $event_id = $event['event_id'];
                    $event_name = $event['name'];
                    $event_date = $event['date'];
                    // ->where('isPaid', '=', FALSE)
                    $usersFromEvent  = app('firebase.firestore')->database()->collection('events/' . $event_id . '/users');
                    if (isset($search) && !empty($search)) {
                        $usersFromEvent = $usersFromEvent->where('name', '=', $search);
                    }
                    $usersFromEvent = $usersFromEvent->documents();
                    foreach ($usersFromEvent as $key => $userFromEvent) {
                        $payment_type = explode("_", $userFromEvent['paymentType']);
                        $dob =  date('Y-m-d', $userFromEvent['birth']);
                        $event_date_changed =  date('Y-m-d', $event_date);
                        $date = new DateTime($dob);
                        $now = new DateTime();
                        $interval = $now->diff($date);
                        if (!isset($userFromEvent['isPaid']) || $userFromEvent['isPaid'] == FALSE) {
                            $payment_users[$key]['name'] = $userFromEvent['name'];
                            $payment_users[$key]['years'] = $interval->y;
                            $payment_users[$key]['event_name'] = $event_name;
                            $payment_users[$key]['event_date'] = $event_date_changed;
                            $payment_users[$key]['img'] = $userFromEvent['imageUrl'];
                            $payment_users[$key]['dob'] = $dob;
                            $payment_users[$key]['city'] = $userFromEvent['city'];
                            $payment_users[$key]['height'] = $userFromEvent['height'];
                            $payment_users[$key]['gender'] = $userFromEvent['gender'];
                            $payment_users[$key]['shirt'] = $userFromEvent['shirt'];
                            $payment_users[$key]['short'] = $userFromEvent['short'];
                            $payment_users[$key]['shose'] = $userFromEvent['shose'];
                            $payment_users[$key]['custom_name'] = $userFromEvent['custom_name'];
                            $payment_users[$key]['user_id'] = $userFromEvent['id'];
                            $payment_users[$key]['event_id'] = $event_id;
                            $payment_users[$key]['paymentType'] = (isset($payment_type[1])) ? $payment_type[1] : '';
                            $payment_users[$key]['price'] = isset($userFromEvent['price']) ? $userFromEvent['price'] : 0;
                            $payment_users[$key]['phone'] = $userFromEvent['phone'];
                        }
                    }
                }
                $data = view('users.types.pendingUsers', compact('payment_users'))->render();
                $response['success'] = true;
                $response['message'] = 'Search Data';
                $response['data'] = $data;
                return response()->json($response);
            }
        }
        return view('users.users_list', compact('joined_user', 'payment_users', 'paid_users'));
    }

    public function dataOld()
    {
        $events = app('firebase.firestore')->database()->collection('events')->documents();
        $joined_user = app('firebase.firestore')->database()->collection('users')->where('status', '=', 'accepted')->documents();
        $payment_users = array();
        $paid_users = array();
        $i = 1;

        foreach ($events as $event) {
            $event_id = $event['event_id'];
            $event_name = $event['name'];
            $event_date = $event['date'];

            $usersFromEvent  = app('firebase.firestore')->database()->collection('events/' . $event_id . '/users')->where('isPaid', '=', FALSE)->documents();
            foreach ($usersFromEvent as $key => $userFromEvent) {
                $payment_users[$i]['name'] = $userFromEvent['name'];
                $payment_type = explode("_", $userFromEvent['paymentType']);
                $dob =  date('Y-m-d', $userFromEvent['birth']);
                $event_date_changed =  date('Y-m-d', $event_date);
                $date = new DateTime($dob);
                $now = new DateTime();
                $interval = $now->diff($date);
                $payment_users[$i]['years'] = $interval->y;
                $payment_users[$i]['event_name'] = $event_name;
                $payment_users[$i]['event_date'] = $event_date_changed;
                $payment_users[$i]['img'] = $userFromEvent['imageUrl'];
                $payment_users[$i]['dob'] = $dob;
                $payment_users[$i]['city'] = $userFromEvent['city'];
                $payment_users[$i]['height'] = $userFromEvent['height'];
                $payment_users[$i]['gender'] = $userFromEvent['gender'];
                $payment_users[$i]['shirt'] = $userFromEvent['shirt'];
                $payment_users[$i]['short'] = $userFromEvent['short'];
                $payment_users[$i]['shose'] = $userFromEvent['shose'];
                $payment_users[$i]['custom_name'] = $userFromEvent['custom_name'];
                $payment_users[$i]['user_id'] = $userFromEvent['id'];
                $payment_users[$i]['event_id'] = $event_id;
                $payment_users[$i]['paymentType'] = (isset($payment_type[1])) ? $payment_type[1] : '';
                $payment_users[$i]['price'] = $userFromEvent['price'];
                $payment_users[$i]['phone'] = $userFromEvent['phone'];

                $i++;
            }
        }

        $j = 1;
        foreach ($events as $e_event) {
            $e_event_id = $e_event['event_id'];
            $e_event_name = $event['name'];
            $event_date = $event['date'];
            $e_usersFromEvent  = app('firebase.firestore')->database()->collection('events/' . $e_event_id . '/users')->where('isPaid', '=', TRUE)->documents();
            foreach ($e_usersFromEvent as $key => $e_userFromEvent) {
                $payment_type = explode("_", $e_userFromEvent['paymentType']);
                $paid_users[$j]['name'] = $e_userFromEvent['name'];
                $event_date_changed =  date('Y-m-d', $event_date);
                $dob =  date('Y-m-d', $e_userFromEvent['birth']);
                $date = new DateTime($dob);
                $now = new DateTime();
                $interval = $now->diff($date);
                $paid_users[$j]['event_name'] = $e_event_name;
                $paid_users[$j]['event_date'] = $event_date_changed;
                $paid_users[$j]['years'] = $interval->y;
                $paid_users[$j]['img'] = $e_userFromEvent['imageUrl'];
                $paid_users[$j]['dob'] = $dob;
                $paid_users[$j]['city'] = $e_userFromEvent['city'];
                $paid_users[$j]['height'] = $e_userFromEvent['height'];
                $paid_users[$j]['gender'] = $e_userFromEvent['gender'];
                $paid_users[$j]['shirt'] = $e_userFromEvent['shirt'];
                $paid_users[$j]['short'] = $e_userFromEvent['short'];
                $paid_users[$j]['shose'] = $e_userFromEvent['shose'];
                $paid_users[$j]['custom_name'] = $e_userFromEvent['custom_name'];
                $paid_users[$j]['user_id'] = $e_userFromEvent['id'];
                $paid_users[$j]['phone'] = $e_userFromEvent['phone'];
                $paid_users[$j]['event_id'] = $event_id;
                $paid_users[$j]['paymentType'] = (isset($payment_type[1])) ? $payment_type[1] : '';
                $j++;
            }
        }
        return view('users.users_list', compact('joined_user', 'payment_users', 'paid_users'));
    }

    public function indexold()
    {
        try {
            $events = app('firebase.firestore')->database()->collection('events')->documents();
            $coupons = app('firebase.firestore')->database()->collection('coupons')->documents();
            $users = app('firebase.firestore')->database()->collection('users')->documents();
            $accepted_user = app('firebase.firestore')->database()->collection('users')->where('status', '=', 'accepted')->documents();
            $joined_user = app('firebase.firestore')->database()->collection('users')->where('status', '=', 'accepted')->documents();
            $groupsList = app('firebase.firestore')->database()->collection('groups')->documents();
            $payment_users = array();
            $paid_users = array();
            $i = 1;

            foreach ($events as $event) {
                $event_id = $event['event_id'];
                $event_name = $event['name'];
                $event_date = $event['date'];

                $usersFromEvent  = app('firebase.firestore')->database()->collection('events/' . $event_id . '/users')->where('isPaid', '=', FALSE)->documents();
                foreach ($usersFromEvent as $key => $userFromEvent) {
                    $payment_users[$i]['name'] = $userFromEvent['name'];
                    $payment_type = explode("_", $userFromEvent['paymentType']);
                    $dob =  date('Y-m-d', $userFromEvent['birth']);
                    $event_date_changed =  date('Y-m-d', $event_date);
                    $date = new DateTime($dob);
                    $now = new DateTime();
                    $interval = $now->diff($date);
                    $payment_users[$i]['years'] = $interval->y;
                    $payment_users[$i]['event_name'] = $event_name;
                    $payment_users[$i]['event_date'] = $event_date_changed;
                    $payment_users[$i]['img'] = $userFromEvent['imageUrl'];
                    $payment_users[$i]['dob'] = $dob;
                    $payment_users[$i]['city'] = $userFromEvent['city'];
                    $payment_users[$i]['height'] = $userFromEvent['height'];
                    $payment_users[$i]['gender'] = $userFromEvent['gender'];
                    $payment_users[$i]['shirt'] = $userFromEvent['shirt'];
                    $payment_users[$i]['short'] = $userFromEvent['short'];
                    $payment_users[$i]['shose'] = $userFromEvent['shose'];
                    $payment_users[$i]['custom_name'] = $userFromEvent['custom_name'];
                    $payment_users[$i]['user_id'] = $userFromEvent['id'];
                    $payment_users[$i]['event_id'] = $event_id;
                    $payment_users[$i]['paymentType'] = (isset($payment_type[1])) ? $payment_type[1] : '';
                    $payment_users[$i]['price'] = $userFromEvent['price'];

                    $i++;
                }
            }

            $j = 1;
            foreach ($events as $e_event) {
                $e_event_id = $e_event['event_id'];
                $e_event_name = $event['name'];
                $event_date = $event['date'];
                $e_usersFromEvent  = app('firebase.firestore')->database()->collection('events/' . $e_event_id . '/users')->where('isPaid', '=', TRUE)->documents();
                foreach ($e_usersFromEvent as $key => $e_userFromEvent) {
                    $payment_type = explode("_", $e_userFromEvent['paymentType']);
                    $paid_users[$j]['name'] = $e_userFromEvent['name'];
                    $event_date_changed =  date('Y-m-d', $event_date);
                    $dob =  date('Y-m-d', $e_userFromEvent['birth']);
                    $date = new DateTime($dob);
                    $now = new DateTime();
                    $interval = $now->diff($date);
                    $paid_users[$j]['event_name'] = $e_event_name;
                    $paid_users[$j]['event_date'] = $event_date_changed;
                    $paid_users[$j]['years'] = $interval->y;
                    $paid_users[$j]['img'] = $e_userFromEvent['imageUrl'];
                    $paid_users[$j]['dob'] = $dob;
                    $paid_users[$j]['city'] = $e_userFromEvent['city'];
                    $paid_users[$j]['height'] = $e_userFromEvent['height'];
                    $paid_users[$j]['gender'] = $e_userFromEvent['gender'];
                    $paid_users[$j]['shirt'] = $e_userFromEvent['shirt'];
                    $paid_users[$j]['short'] = $e_userFromEvent['short'];
                    $paid_users[$j]['shose'] = $e_userFromEvent['shose'];
                    $paid_users[$j]['custom_name'] = $e_userFromEvent['custom_name'];
                    $paid_users[$j]['user_id'] = $e_userFromEvent['id'];
                    $paid_users[$j]['event_id'] = $event_id;
                    $paid_users[$j]['paymentType'] = (isset($payment_type[1])) ? $payment_type[1] : '';
                    $j++;
                }
            }

            $today_date = date('d-m-y');
            $usersAvalibility = app('firebase.firestore')->database()->collection('usersAvalibility')->documents();
            $users_id_array = array();
            $k = 0;

            foreach ($usersAvalibility as $key => $userAvalibility) {
                $user_key = array_search($today_date, $userAvalibility['dates']);
                if ($user_key !== false) {
                    $k++;
                    $users_id_array[$k] = (string) $userAvalibility["user_id"];
                }
            }

            if (!empty($users_id_array)) {

                $users_available = app('firebase.firestore')->database()->collection('users')->where('id', 'in', $users_id_array)->documents();
            } else {
                $users_available = array();
            }
            $cites = $this->cities();

            $groups = [];
            foreach ($groupsList as $group) {
                $tempGroup = $group->data();
                $tempGroup["id"] = $group->id();
                $tempGroup["count"] = sizeof($tempGroup['users']);
                $groups[] = $tempGroup;
            }

            // $users_available = app('firebase.firestore')->database()->collection('users')->where('id', 'in',$users_id_array)->documents();
            return view('home', compact('events', 'users', 'coupons', 'joined_user', 'payment_users', 'paid_users', 'users_available', 'accepted_user', 'cites', 'groups'));
        } catch (\Exception $e) {
            return $e;
        }
    }
    public function get_users_available(Request $request)
    {
        $date = $request->date;
        $date = date_create($date);
        $date = date_format($date, "d-m-y");

        $usersAvalibility = app('firebase.firestore')->database()->collection('usersAvalibility')->documents();
        $users_id_array = array();
        $k = 0;
        foreach ($usersAvalibility as $key => $userAvalibility) {
            $user_key = array_search($date, $userAvalibility['dates']);
            if ($user_key !== false) {
                $k++;
                $users_id_array[$k] = (string) $userAvalibility["user_id"];
            }
        }
        if (!empty($users_id_array)) {
            $users_available = app('firebase.firestore')->database()->collection('users')->where('id', 'in', $users_id_array)->documents();
            $html = '<div class="userAvailableList" >';
            foreach ($users_available as $user_available) :
                $dob =  date('Y-m-d', $user_available['birth']);

                $html = $html .  '<div class="card mb-4 mt-4" >
                <div class="card-body" >
                    <div class="row mb-2 justify-content-end pt-2" style="width: 100%;margin: 0px;padding-bottom: 10px;">
                        <div class="col-lg-4 mobileUserView">
                            <div  class="cirlce">
                                <img width="100%" src="' . $user_available["imageUrl"] . '"/>
                            </div>
                            <div>
                        </div>
                        </div>

                        <div class="col-lg-8 text-end mobileUserDetail">
                            <div class="user_detail onLine"><div>' . $user_available["name"] . '</div> : <div> שם   </div></div> <br>
                            <div class="user_detail onLine"><div>' . $dob . '</div> : <div> גיל   </div> </div>  <br>
                            <div class="user_detail onLine"><div>' . $user_available["city"] . '</div> : <div> עיר   </div></div>  <br>
                            <div class="user_detail onLine"><div>' . $user_available["height"] . '</div> : <div> גובה   </div>  </div>  <br>
                            <div class="user_detail onLine"><div>' . $user_available["gender"] . '</div>  :  <div> מגדר  </div></div>  <br>
                            <div class="user_detail onLine"><div>' . $user_available["shirt"] . '</div> : <div> חולצה  </div> </div>  <br>
                            <div class="user_detail onLine"><div>' . $user_available["short"] . '</div> : <div> מכנס   </div></div>  <br>
                            <div class="user_detail onLine"><div>' . $user_available["shose"] . '</div> <div> נעליים  </div>  </div>  <br>
                            <div class="user_detail onLine"><div>' . $user_available["custom_name"] . '</div> : <div> תיאור משתמש  </div> </div>  <br>
                            <div class="user_detail onLine"><div>' . $user_available["phone"] . '</div> : <div> טלפון  </div> </div>  <br>
                        </div>
                    </div>
                </div>
            </div>';

            endforeach;
            $html = $html . '</div>';
        } else {
            $html = '<div class="userAvailableList" >';
            $html = $html .  '<div class="card mb-4 mt-4 text-center pt-2" >
            <h3>No User Available</h3>
        </div>';
            $html = $html . '</div>';
        }


        //$user = app('firebase.firestore')->database()->collection('coupons')->document($id)->delete();

        return response()->json(array('msg' => $html), 200);
    }
    public function sendNotificationForEvent(Request $request)
    {
        $event_id = $request->event;
        $eventRef = app('firebase.firestore')->database()->collection('events')->document($event_id)->snapshot();
        $users = $eventRef->data()['user_ids_for_notifications'];
        if (sizeof($users) > 0) {
            $conditionParams = [];
            $tempParams['column'] = 'id';
            $tempParams['value'] = $users;
            $tempParams['condition'] = 'in';
            $conditionParams[] = $tempParams;
            $users = self::Model('users', true, $conditionParams);
            foreach ($users as $user) {
                $fcm = $user['token'];
                $title = "Nuri Casting";
                //$body = "יום צילום חדש זמין באפליקציה, תרצו להשתתף?";
                $body = " יום צילומים חדש זמין באפליקציה, האם תרצה להשתתף? ";
                $this->sendNotification($fcm, $title, $body, $event_id);
            }
            $msg =  'Notification sent successfully';
        } else {
            $msg =  'No user found to send notification';
        }
        return response()->json(array('msg' => $msg), 200);
    }
    public function bankDetail(Request $request)
    {
        $userId = $request->user_id;
        $collection = 'users/' . $userId . '/Bank';
        $bankdetails = app('firebase.firestore')->database()->collection($collection)->document('bankinformation')->snapshot();
        if ($bankdetails->data() && !empty($bankdetails->data())) {
            return response()->json(['success' => true, 'data' => $bankdetails->data(), 'message' => 'Bank Details found!']);
        } else {
            return response()->json(['success' => false, 'data' => null, 'message' => 'Bank Details not found!']);
        }
    }
    public function create_events(Request $request)
    {
        $users_list_notify = $request->users;
        $groups_list_notify = $request->groups;
        $userids_to_notify = [];

        $date =  strtotime($request->date);
        $eventRef = app('firebase.firestore')->database()->collection('events')->newDocument();
        $lang['ru'] = [
            "free_text" => TranslateTrait::translate($request->free_text, 'ru'),
            "fuel_info" => TranslateTrait::translate($request->fuel_info, 'ru'),
            "additional_info" => TranslateTrait::translate($request->additional_info, 'ru'),
            "pickup_info" => TranslateTrait::translate($request->pickup_info, 'ru'),
        ];
        $lang['en'] = [
            "free_text" => TranslateTrait::translate($request->free_text, 'en'),
            "fuel_info" => TranslateTrait::translate($request->fuel_info, 'en'),
            "additional_info" => TranslateTrait::translate($request->additional_info, 'en'),
            "pickup_info" => TranslateTrait::translate($request->pickup_info, 'en'),
        ];
        $lang['ar'] = [
            "free_text" => TranslateTrait::translate($request->free_text, 'ar'),
            "fuel_info" => TranslateTrait::translate($request->fuel_info, 'ar'),
            "additional_info" => TranslateTrait::translate($request->additional_info, 'ar'),
            "pickup_info" => TranslateTrait::translate($request->pickup_info, 'ar'),
        ];
        $lang['he'] = [
            "free_text" => TranslateTrait::translate($request->free_text, 'he'),
            "fuel_info" => TranslateTrait::translate($request->fuel_info, 'he'),
            "additional_info" => TranslateTrait::translate($request->additional_info, 'he'),
            "pickup_info" => TranslateTrait::translate($request->pickup_info, 'he'),
        ];
        $eventRef->set([
            'additional_info' => $request->additional_info,
            'name'            => $request->event_name,
            'date'            => $date,
            'free_text'       => $request->free_text,
            'pickup_info'     => $request->pickup_info,
            'fuel_info'       => $request->fuel_info,
            'price'           => $request->price,
            'event_id'        => $eventRef->id(),
            'status'          => 'active',
            'completion_time' => 0,
            'payment_date' => $request->payment_date,
            'creater_name' => $request->creater_name,
            'lang' => $lang
        ]);
        $event_id = $eventRef->id();
        if (is_null($groups_list_notify) && is_null($users_list_notify)) {
            $to_height = $request->to_height;
            $height   = $request->height;
            $gender   = $request->gender;
            $city     = $request->city;

            if (is_null($city)) {
                $is_city = 'empty';
            } else {
                $is_city = 'notempty';
            }

            $to_age   = $request->to_age;
            $age      = $request->age;
            // dd($to_height, $height, $gender, $city, $is_city, $to_age, $age);
            if (!empty($to_height) || !empty($height) ||  !empty($gender) || $is_city != 'empty' || !empty($to_age) || !empty($age)) {

                $users = app('firebase.firestore')->database()->collection('users')->documents();
                $from_age = $age;
                $to_age = $to_age;

                if (!empty($to_height) && !empty($height)) {
                    $heightSet = TRUE;
                } else {
                    $heightSet = FALSE;
                }
                if (!empty($to_age) && !empty($age)) {
                    $ageSet = TRUE;
                } else {
                    $ageSet = FALSE;
                }

                if ($heightSet === TRUE &&  empty($gender) && $is_city == 'empty' && $ageSet === FALSE) {
                    echo  'only Height condition satisfied';
                    foreach ($users as $key => $user) {
                        if ($user['height'] <= $to_height && $user['height'] >= $height) {
                            array_push($userids_to_notify, $user['id']);
                            $fcm = $user['token'];
                            $title = "Nuri Casting";
                            //$body = "יום צילום חדש זמין באפליקציה, תרצו להשתתף?";
                            $body = " יום צילומים חדש זמין באפליקציה, האם תרצה להשתתף? ";
                            $this->sendNotification($fcm, $title, $body, $event_id);
                        }
                    }
                } elseif ($heightSet === TRUE &&  !empty($gender) && $is_city == 'empty' && $ageSet === FALSE) {
                    echo  'only Height and gender condition satisfied';
                    //if($user['gender'] == $gender && $user['city'] == $city && $user['height'] <= $to_height && $user['height'] >= $height ){
                    foreach ($users as $key => $user) {
                        if ($user['height'] <= $to_height && $user['height'] >= $height && $user['gender'] == $gender) {
                            array_push($userids_to_notify, $user['id']);
                            $fcm = $user['token'];
                            $title = "Nuri Casting";
                            // $body = "יום צילום חדש זמין באפליקציה, תרצו להשתתף?";
                            $body = " יום צילומים חדש זמין באפליקציה, האם תרצה להשתתף? ";
                            $this->sendNotification($fcm, $title, $body, $event_id);
                        }
                    }
                } elseif ($heightSet === TRUE &&  !empty($gender) && $is_city != 'empty' && $ageSet === FALSE) {
                    echo "only Height and gender  and city condition satisfied";
                    foreach ($users as $key => $user) {
                        $city_key = array_search($user['city'], $city);
                        if ($city_key !== false) {
                            if ($user['height'] <= $to_height && $user['height'] >= $height && $user['gender'] == $gender) {
                                array_push($userids_to_notify, $user['id']);
                                $fcm = $user['token'];
                                $title = "Nuri Casting";
                                //$body = "יום צילום חדש זמין באפליקציה, תרצו להשתתף?";
                                $body = " יום צילומים חדש זמין באפליקציה, האם תרצה להשתתף? ";
                                $this->sendNotification($fcm, $title, $body, $event_id);
                            }
                        }
                    }
                } elseif ($heightSet === TRUE &&  !empty($gender) && $is_city != 'empty' && $ageSet === TRUE) {
                    echo  'all condition satisfied';
                    foreach ($users as $key => $user) {
                        $year = $this->getYearsDiffByDate($user['birth']);
                        $city_key = array_search($user['city'], $city);
                        if ($city_key !== false) {
                            if ($user['height'] <= $to_height && $user['height'] >= $height && $user['gender'] == $gender &&  $year <= $to_age  && $year >= $from_age) {
                                array_push($userids_to_notify, $user['id']);
                                $fcm = $user['token'];
                                $title = "Nuri Casting";
                                //$body = "יום צילום חדש זמין באפליקציה, תרצו להשתתף?";
                                $body = " יום צילומים חדש זמין באפליקציה, האם תרצה להשתתף? ";
                                $this->sendNotification($fcm, $title, $body, $event_id);
                            }
                        }
                    }
                } elseif ($heightSet === TRUE &&  empty($gender) && $is_city != 'empty' && $ageSet === FALSE) {
                    echo 'only Height and city condition satisfied';
                    foreach ($users as $key => $user) {
                        $city_key = array_search($user['city'], $city);
                        if ($city_key !== false) {
                            if ($user['height'] <= $to_height && $user['height'] >= $height) {
                                array_push($userids_to_notify, $user['id']);
                                $fcm = $user['token'];
                                $title = "Nuri Casting";
                                //$body = "יום צילום חדש זמין באפליקציה, תרצו להשתתף?";
                                $body = " יום צילומים חדש זמין באפליקציה, האם תרצה להשתתף? ";
                                $this->sendNotification($fcm, $title, $body, $event_id);
                            }
                        }
                    }
                } elseif ($heightSet === TRUE &&  empty($gender) && $is_city == 'empty' && $ageSet === TRUE) {
                    echo 'only Height and age condition satisfied';
                    foreach ($users as $key => $user) {
                        $year = $this->getYearsDiffByDate($user['birth']);
                        if ($user['height'] <= $to_height && $user['height'] >= $height && $year <= $to_age  &&  $year >= $from_age) {
                            array_push($userids_to_notify, $user['id']);
                            $fcm = $user['token'];
                            $title = "Nuri Casting";
                            //$body = "יום צילום חדש זמין באפליקציה, תרצו להשתתף?";
                            $body = " יום צילומים חדש זמין באפליקציה, האם תרצה להשתתף? ";
                            $this->sendNotification($fcm, $title, $body, $event_id);
                        }
                    }
                } elseif ($heightSet === FALSE &&  !empty($gender) && $is_city == 'empty' && $ageSet === FALSE) {
                    echo 'only Gender condition satisfied';
                    foreach ($users as $key => $user) {
                        if ($user['gender'] == $gender) {
                            array_push($userids_to_notify, $user['id']);
                            $fcm = $user['token'];
                            $title = "Nuri Casting";
                            // $body = "יום צילום חדש זמין באפליקציה, תרצו להשתתף?";
                            $body = " יום צילומים חדש זמין באפליקציה, האם תרצה להשתתף? ";
                            $this->sendNotification($fcm, $title, $body, $event_id);
                        }
                    }
                } elseif ($heightSet === FALSE &&  !empty($gender) && $is_city != 'empty' && $ageSet === FALSE) {
                    echo 'only Gender and city condition satisfied';
                    foreach ($users as $key => $user) {
                        $city_key = array_search($user['city'], $city);
                        if ($city_key !== false) {
                            if ($user['gender'] == $gender) {
                                array_push($userids_to_notify, $user['id']);
                                $fcm = $user['token'];
                                $title = "Nuri Casting";
                                //$body = "יום צילום חדש זמין באפליקציה, תרצו להשתתף?";
                                $body = " יום צילומים חדש זמין באפליקציה, האם תרצה להשתתף? ";
                                $this->sendNotification($fcm, $title, $body, $event_id);
                            }
                        }
                    }
                } elseif ($heightSet === FALSE &&  !empty($gender) && $is_city != 'empty' && $ageSet === TRUE) {
                    echo  'only Gender and city and age condition satisfied';
                    foreach ($users as $key => $user) {
                        $year = $this->getYearsDiffByDate($user['birth']);
                        $city_key = array_search($user['city'], $city);
                        if ($city_key !== false) {
                            if ($user['gender'] == $gender  &&  $year <= $to_age  &&  $year >= $from_age) {
                                array_push($userids_to_notify, $user['id']);
                                $fcm = $user['token'];
                                $title = "Nuri Casting";
                                //  $body = "יום צילום חדש זמין באפליקציה, תרצו להשתתף?";
                                $body = " יום צילומים חדש זמין באפליקציה, האם תרצה להשתתף? ";
                                $this->sendNotification($fcm, $title, $body, $event_id);
                            }
                        }
                    }
                } elseif ($heightSet === TRUE &&  !empty($gender) && $is_city == 'empty' && $ageSet === TRUE) {
                    echo 'only Height and age and gender condition satisfied';
                    foreach ($users as $key => $user) {
                        $year = $this->getYearsDiffByDate($user['birth']);
                        if ($user['height'] <= $to_height && $user['height'] >= $height && $year <= $to_age  &&  $year >= $from_age && $user['gender'] == $gender) {
                            array_push($userids_to_notify, $user['id']);
                            $fcm = $user['token'];
                            $title = "Nuri Casting";
                            //$body = "יום צילום חדש זמין באפליקציה, תרצו להשתתף?";
                            $body = " יום צילומים חדש זמין באפליקציה, האם תרצה להשתתף? ";
                            $this->sendNotification($fcm, $title, $body, $event_id);
                        }
                    }
                } elseif ($heightSet === FALSE &&  empty($gender) && $is_city != 'empty' && $ageSet === FALSE) {
                    echo  'only city';
                    foreach ($users as $key => $user) {
                        $city_key = array_search($user['city'], $city);
                        if ($city_key !== false) {
                            array_push($userids_to_notify, $user['id']);
                            $fcm = $user['token'];
                            $title = "Nuri Casting";
                            //$body = "יום צילום חדש זמין באפליקציה, תרצו להשתתף?";
                            $body = " יום צילומים חדש זמין באפליקציה, האם תרצה להשתתף? ";
                            $this->sendNotification($fcm, $title, $body, $event_id);
                        }
                    }
                } elseif ($heightSet === FALSE &&  empty($gender) && $is_city != 'empty' && $ageSet === TRUE) {
                    echo 'only city and age condition satisfied';
                    foreach ($users as $key => $user) {
                        $year = $this->getYearsDiffByDate($user['birth']);
                        $city_key = array_search($user['city'], $city);
                        if ($city_key !== false) {
                            if ($year <= $to_age  &&   $year >= $from_age) {
                                array_push($userids_to_notify, $user['id']);
                                $fcm = $user['token'];
                                $title = "Nuri Casting";
                                // $body = "יום צילום חדש זמין באפליקציה, תרצו להשתתף?";
                                $body = " יום צילומים חדש זמין באפליקציה, האם תרצה להשתתף? ";
                                $this->sendNotification($fcm, $title, $body, $event_id);
                            }
                        }
                    }
                } elseif ($heightSet === FALSE &&  empty($gender) && $is_city == 'empty' && $ageSet === TRUE) {
                    echo 'only age condition satisfied';

                    foreach ($users as $key => $user) {
                        $year = $this->getYearsDiffByDate($user['birth']);

                        if ($year <= $to_age  &&  $year >= $from_age) {
                            array_push($userids_to_notify, $user['id']);
                            $fcm = $user['token'];
                            $title = "Nuri Casting";
                            // $body = "יום צילום חדש זמין באפליקציה, תרצו להשתתף?";
                            $body = " יום צילומים חדש זמין באפליקציה, האם תרצה להשתתף? ";
                            $this->sendNotification($fcm, $title, $body, $event_id);
                        }
                    }
                }
            } else {
                $users = app('firebase.firestore')->database()->collection('users')->documents();
                foreach ($users as $key => $user) {
                    array_push($userids_to_notify, $user['id']);
                    $fcm = $user['token'];
                    $title = "Nuri Casting";
                    //$body = "יום צילום חדש זמין באפליקציה, תרצו להשתתף?";
                    $body = " יום צילומים חדש זמין באפליקציה, האם תרצה להשתתף? ";
                    $this->sendNotification($fcm, $title, $body, $event_id);
                }
            }
        } else {
            if (!is_null($groups_list_notify)) {
                echo "group case";
                $conditionParams = [];
                $tempParams['column'] = 'id';
                $tempParams['value'] = $groups_list_notify;
                $tempParams['condition'] = 'in';
                $conditionParams[] = $tempParams;
                $groups = self::Model('groups', true, $conditionParams);
                foreach ($groups as $group) {
                    $conditionParams = [];
                    $tempParams['column'] = 'id';
                    $tempParams['value'] = $group['users'];
                    $tempParams['condition'] = 'in';
                    $conditionParams[] = $tempParams;
                    $users = self::Model('users', true, $conditionParams);
                    foreach ($users as $user) {
                        array_push($userids_to_notify, $user['id']);
                        $fcm = $user['token'];
                        $title = "Nuri Casting";
                        //$body = "יום צילום חדש זמין באפליקציה, תרצו להשתתף?";
                        $body = " יום צילומים חדש זמין באפליקציה, האם תרצה להשתתף? ";
                        $this->sendNotification($fcm, $title, $body, $event_id);
                    }
                }
            }
            if (!is_null($users_list_notify)) {
                echo "user case";
                foreach ($users_list_notify as $userToken) {
                    $user = explode('~~', $userToken);
                    array_push($userids_to_notify, $user[0]);
                    $fcm = $user[1];
                    $title = "Nuri Casting";
                    //$body = "יום צילום חדש זמין באפליקציה, תרצו להשתתף?";
                    $body = " יום צילומים חדש זמין באפליקציה, האם תרצה להשתתף? ";
                    $this->sendNotification($fcm, $title, $body, $event_id);
                }
            }
        }
        $update_array = [
            ['path' => 'user_ids_for_notifications', 'value' => $userids_to_notify],
        ];
        $events = app('firebase.firestore')->database()->collection('events')->document($event_id)->update($update_array);

        Session::flash('message', 'Information Uploaded');
        return back()->withInput();
    }
    public function create_coupon(Request $request)
    {
        $couponRef = app('firebase.firestore')->database()->collection('coupons')->newDocument();
        $couponRef->set([
            'name'      => $request->name,
            'coupon_type' => $request->coupon_type,
            'coupon_id' => $couponRef->id(),
        ]);
        $data['name']      = $request->name;
        $data['coupon_type']      = $request->coupon_type;
        $data['coupon_id'] = $couponRef->id();
        $data['msg'] =  'New Coupon Created Successfully';
        return response()->json(array('data' => $data), 200);
    }
    public function delete_coupon(Request $request)
    {
        $id = $request->id;
        $user = app('firebase.firestore')->database()->collection('coupons')->document($id)->delete();
        $msg =  'Coupon Removed Successfully';
        return response()->json(array('msg' => $msg), 200);
    }
    public function edit_event($evenet_id)
    {
        $event_detail = app('firebase.firestore')->database()->collection('events')->document($evenet_id)->snapshot();

        return view('casting.edit-event', compact('event_detail'));
    }
    public function update_event(Request $request)
    {
        $event_id = $request->event_id;
        $date =  strtotime($request->date);
        if ($request->status == 'complete') {
            $current_date_time = date('Y-m-d H.i.s');
            $completion_time = strtotime($current_date_time);
            $users  = app('firebase.firestore')->database()->collection('events/' . $event_id . '/users')->documents();
            foreach ($users as $user) {
                if ($user['event_status'] == 'pending') {
                    $fcm = $user['token'];
                    $title = "Nuri Casting";
                    $body = " לצערינו- לא התקבלת ליום הצילום הנ״ל, נשמח שתגיש מועמדויות נוספות בהמשך! ";
                    $this->sendNotification($fcm, $title, $body);
                }
            }
        } else {
            $completion_time = 0;
        }

        $update_array = [
            ['path' => 'name', 'value' => $request->name],
            ['path' => 'date', 'value' =>  $date],
            ['path' => 'additional_info', 'value' => $request->additional_info],
            ['path' => 'free_text', 'value' => $request->free_text],
            ['path' => 'pickup_info', 'value' => $request->pickup_info],
            ['path' => 'fuel_info', 'value' => $request->fuel_info],
            ['path' => 'price', 'value' => $request->price],
            ['path' => 'status', 'value' => $request->status],
            ['path' => 'completion_time', 'value' => $completion_time],
        ];
        $events = app('firebase.firestore')->database()->collection('events')->document($event_id)->update($update_array);
        return redirect('/casting');
    }
    public function reject_user(Request $request)
    {
        $id = $request->id;
        $student = app('firebase.firestore')->database()->collection('users')->document($id)->update([['path' => 'status', 'value' => 'rejected']]);
        $msg =  'User Rejected Successfully';
        return response()->json(array('msg' => $msg), 200);
    }
    public function accept_user(Request $request)
    {
        $id = $request->id;
        $user_detail = app('firebase.firestore')->database()->collection('users')->document($id)->snapshot();

        if ($user_detail->data()['custom_name'] != '') {
            $fcm = $user_detail->data()['token'];

            $user = app('firebase.firestore')->database()->collection('users')->document($id)->update([['path' => 'status', 'value' => 'accepted']]);
            $fcm = $user_detail->data()['token'];
            $title = "Nuri Casting";
            $body = " החשבון שלך אושר על ידי מנהל המערכת ";
            $this->sendNotification($fcm, $title, $body);
            $msg =  'User Accepted Successfully';
            $error = '0';
        } else {
            $msg =  'Please Assign User Custom Name First';
            $error = '1';
        }
        return response()->json(array('msg' => $msg, 'error' => $error), 200);
    }
    public function custom_username(Request $request)
    {
        $id = $request->id;
        $name = $request->name;
        $user = app('firebase.firestore')->database()->collection('users')->document($id)->update([['path' => 'custom_name', 'value' => $name]]);
        $msg =  'User Title Updated Successfully';
        return response()->json(array('msg' => $msg), 200);
    }
    public function user_event($event_id)
    {
        $event = app('firebase.firestore')->database()->collection('events')->document($event_id)->snapshot();
        $users  = app('firebase.firestore')->database()->collection('events/' . $event_id . '/users')->documents();
        $approved = 0;
        foreach ($users as $user) {
            if ($user->data()['event_status'] == "approved") {
                $approved = $approved + 1;
            }
        }
        return view('casting.user-event', compact('event', 'users', 'approved'));
    }
    public function reject_user_for_event(Request $request)
    {
        $event_id = $request->event_id;
        $user_id  = $request->id;
        $user_events = app('firebase.firestore')->database()->collection('events/' . $event_id . '/users')->documents();
        $user_array_status = [];
        foreach ($user_events as $user) {
            $tempArray = ['id' => $user->data()['id'], 'status' => $user->data()['event_status'] != '' ? $user->data()['event_status'] : 'pending'];
            if ($user_id == $user->data()['id']) {
                $tempArray['status'] = "rejected";
            }
            array_push($user_array_status, $tempArray);
        }
        $key = array_search($user_id, array_column($user_array_status, 'id'));
        $msg = '';
        $data = [];
        if ($key !== false) {
            $student = app('firebase.firestore')->database()->collection('events')->document($event_id)->update([['path' => 'users_status', 'value' => $user_array_status]]);
            app('firebase.firestore')->database()->collection('events/' . $event_id . '/users')->document($user_id)->update([['path' => 'event_status', 'value' => 'rejected']]);
            $user  = app('firebase.firestore')->database()->collection('events/' . $event_id . '/users')->document($user_id)->snapshot()->data();
            $fcm = $user['token'];
            $title = "Nuri Casting";
            $body = " לצערינו- לא התקבלת ליום הצילום הנ״ל, נשמח שתגיש מועמדויות נוספות בהמשך! ";
            $this->sendNotification($fcm, $title, $body, $event_id);
            $msg =  'User Rejected Successfully';
            $data = [];
        } else {
            $msg =  'Selected user not found';
            $data = $user_array_status;
        }
        return response()->json(array('msg' => $msg, 'data' => $data), 200);
    }
    public function accept_user_for_event(Request $request)
    {
        $event_id = $request->event_id;
        $user_id  = $request->id;
        $user_events = app('firebase.firestore')->database()->collection('events/' . $event_id . '/users')->documents();
        $user_array_status = [];
        foreach ($user_events as $user) {
            $tempArray = ['id' => $user->data()['id'], 'status' => $user->data()['event_status'] != '' ? $user->data()['event_status'] : 'pending'];
            if ($user_id == $user->data()['id']) {
                $tempArray['status'] = "approved";
            }
            array_push($user_array_status, $tempArray);
        }
        $key = array_search($user_id, array_column($user_array_status, 'id'));
        $msg = '';
        $data = [];
        if ($key !== false) {
            $student = app('firebase.firestore')->database()->collection('events')->document($event_id)->update([['path' => 'users_status', 'value' => $user_array_status]]);
            $users   = app('firebase.firestore')->database()->collection('events/' . $event_id . '/users')->document($user_id)->update([['path' => 'event_status', 'value' => 'approved']]);
            $user    = app('firebase.firestore')->database()->collection('events/' . $event_id . '/users')->document($user_id)->snapshot();
            $fcm     = $user->data()['token'];
            $title   = "Nuri Casting";
            $body    = "בקשתך להשתתפות ביום הצילום אושרה";
            $this->sendNotification($fcm, $title, $body, $event_id);
            $msg =  'User Approved Successfully';
            $data = [];
        } else {
            $msg =  'Selected user not found';
            $data = $user_array_status;
        }
        return response()->json(array('msg' => $msg, 'data' => $data), 200);
    }
    public function sendNotification($fcm_tokens, $title, $body, $event_id = null)
    {
        try {
            $data  = [];
            if ($event_id) {
                // $data["notification"]["click_action"] = "Details";
                // $data["data"] = [
                //     "event_id" => $event_id
                // ];
                $data = [
                    "event_id" => $event_id
                ];
            }
            Log::debug("event_id = " . $event_id);
            Log::debug("fcm = " . json_encode($fcm_tokens));
            Log::debug("title = " . $title);
            Log::debug("body = " . $body);
            Log::debug("data = " . json_encode($data));

            if (is_string($fcm_tokens) && $fcm_tokens) {
                $fcm_tokens = [$fcm_tokens];
            } else if ((is_array($fcm_tokens) && count($fcm_tokens) == 0) || $fcm_tokens == null) {
                return [true, "No FCM Tokens Found"];
            }
            foreach ($fcm_tokens as $fcm) {
                $factory = (new Factory)->withServiceAccount(config('firebase.credentials.file'));
                $messaging = $factory->createMessaging();
                $message = CloudMessage::withTarget('token', $fcm)
                    ->withNotification(Messaging\Notification::create($title, $body))
                    ->withData($data)
                    ->withAndroidConfig([
                        'notification' => [
                            'sound' => 'default'  // or specify your custom sound file name (e.g., 'sound.mp3')
                        ]
                    ])
                    ->withApnsConfig([
                        'payload' => [
                            'aps' => [
                                'sound' => 'default'  // or specify your custom sound file name (e.g., 'sound.aiff')
                            ]
                        ]
                    ]);
                $response = $messaging->send($message);
                Log::debug(json_encode($response));
            }
            Log::debug("Notification Sent Successfully");
            return [true, "Notification Sent Successfully"];
        } catch (Exception $e) {
            Log::debug($e->getMessage());
            Log::debug($e->getLine());
            return [false, $e->getMessage(), $e->getLine()];
        } catch (Error $e) {
            Log::debug($e->getMessage());
            Log::debug($e->getLine());
            return [false, $e->getMessage(), $e->getLine()];
        }
    }
    public function sendNotificationOLD($fcm, $title, $body, $event_id = null)
    {

        $SERVER_API_KEY = config('firebase.legacy_fcm_secondary_server_key');
        $registration_ids = $fcm;
        $data = [
            "registration_ids" =>  array($registration_ids),
            "sound" => 'true',
            "notification" => [
                "title" => $title,
                "body" => $body,
                "sound" => 'default',
            ],
        ];
        if ($event_id) {
            $data["notification"]["click_action"] = "Details";
            $data["data"] = [
                "event_id" => $event_id
            ];
        }
        $dataString = json_encode($data);
        $headers = [
            'Authorization: key=' . $SERVER_API_KEY,
            'Content-Type: application/json',
        ];
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);
        $response = curl_exec($ch);
    }

    public function ConfirmDriver(Request $request)
    {
        $id = $request->id;

        $student = app('firebase.firestore')->database()->collection('DriverUsers')->document($id)->update([['path' => 'isApproved', 'value' => TRUE]]);
        $drivers = app('firebase.firestore')->database()->collection('DriverUsers')->where('docId', '=', $id)->documents();
        $fcm = "";
        foreach ($drivers as $driver) {
            $fcm = $driver['fcm'];
        }
        $SERVER_API_KEY = config('firebase.legacy_fcm_server_key');
        $registration_ids = $fcm;

        $data = [
            "registration_ids" =>  array($registration_ids),
            "sound" => 'true',
            "notification" => [
                "title" => "LY - Driver",
                "body" => "איזה כיף! חשבונך אושר ומעכשיו תוכל להתחיל לקבל נסיעות",
                "sound" => 'default',
            ]
        ];
        $dataString = json_encode($data);

        $headers = [
            'Authorization: key=' . $SERVER_API_KEY,
            'Content-Type: application/json',
        ];

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);

        $response = curl_exec($ch);

        $msg = "Driver confirmed";
        return response()->json(array('msg' => $msg), 200);
        // echo "<h1>".'updated'."</h1>";
    }
    public function ConfirmRide(Request $request)
    {
        $id = $request->id;
        $student = app('firebase.firestore')->database()->collection('Rides')->document($id)->update([['path' => 'status', 'value' => 'approved']]);

        $msg = "Ride confirmed";
        return response()->json(array('msg' => $msg), 200);
    }
    public function AdminTakeIt(Request $request)
    {

        $id = $request->id;
        $uid = $request->uid;

        $student = app('firebase.firestore')->database()->collection('Rides')->document($id)->update([['path' => 'status', 'value' => 'assigned'], ['path' => 'driverId', 'value' => 'oYvi0CN3MoYdDLF0OFISqmPc6Km2']]);
        $drivers = app('firebase.firestore')->database()->collection('ClientUsers')->where('docId', '=', $uid)->documents();
        $fcm = "";
        foreach ($drivers as $driver) {
            $fcm = $driver['fcm'];
        }
        $SERVER_API_KEY = config('firebase.legacy_fcm_server_key');
        $registration_ids = $fcm;

        $data = [
            "registration_ids" =>  array($registration_ids),
            "notification" => [
                "title" => "LY - Client",
                "body" => "איזה כיף! הנהג אישר את הנסיעה",
                "sound" => 'default',
            ]
        ];
        $dataString = json_encode($data);

        $headers = [
            'Authorization: key=' . $SERVER_API_KEY,
            'Content-Type: application/json',
        ];

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);

        $response = curl_exec($ch);

        // //return back()->with('success', 'Notification send successfully.');
        $msg = "Ride Assigned";
        return response()->json(array('msg' => $msg), 200);
    }

    public function updatePriceByCity(Request $request)
    {
        $name = $request->name;
        $price = (int) $request->price;
        $student = app('firebase.firestore')->database()->collection('Cities')->document($name)->update([['path' => 'price', 'value' => $price]]);
        $msg = "Price Updated";
        return response()->json(array('msg' => $msg), 200);
    }
    public function get_mesg(Request $request)
    {
        echo $request->id;
    }

    public function customer()
    {
        $userid = Session::get('uid');
        return view('customers', compact('userid'));
    }
    public function getYearsDiffByDate($userDob)
    {
        $dob =  date('Y-m-d', $userDob);
        $date = new DateTime($dob);
        $now =  new DateTime();
        $interval = $now->diff($date);
        $year = $interval->y;
        return  $year;
    }

    public function ask_documents(Request $request)
    {
        $event_id = $request->event_id;
        $user_id = $request->user_id;
        $user_detail = app('firebase.firestore')->database()->collection('users')->document($user_id)->snapshot();
        $event = app('firebase.firestore')->database()->collection('events')->document($event_id)->snapshot();
        $users_status = $event->data()['users_status'];
        $array = array();
        $key = array_search($user_id, array_column($users_status, 'id'));
        if ($key !== false) {
            $users_status[$key]['status'] = 'waiting';
            $student = app('firebase.firestore')->database()->collection('events')->document($event_id)->update([['path' => 'users_status', 'value' => $users_status]]);
        }
        $fcm = $user_detail->data()['token'];
        $title   = "Nuri Casting";
        $body    = " התשלום מוכן, ממתין לקבלת אסמכתא ";
        $this->sendNotification($fcm, $title, $body);

        $msg =  'Notification send';
        return response()->json(array('msg' =>  $msg), 200);
    }
    public function paid_to_user(Request $request)
    {
        $event_id = $request->event_id;
        $user_id = $request->user_id;
        // paid status on user array

        $event = app('firebase.firestore')->database()->collection('events')->document($event_id)->snapshot();

        $users_status = $event->data()['users_status'];

        $array = array();

        $key = array_search($user_id, array_column($users_status, 'id'));
        if ($key !== false) {

            $users_status[$key]['status'] = 'paid';
            $student = app('firebase.firestore')->database()->collection('events')->document($event_id)->update([['path' => 'users_status', 'value' => $users_status]]);
        }
        //paid status on user array
        $user_detail = app('firebase.firestore')->database()->collection('users')->document($user_id)->snapshot();
        $fcm = $user_detail->data()['token'];
        $title   = "Nuri Casting";
        $body    = "התשלום עבור השתתפותך ביום הצילום בוצע בהצלחה, תודה על השתתפותך";
        $this->sendNotification($fcm, $title, $body);
        $users  = app('firebase.firestore')->database()->collection('events/' . $event_id . '/users')->document($user_id)->update([['path' => 'isPaid', 'value' => TRUE]]);
        $msg =  'Paid to user';
        return response()->json(array('msg' =>  $msg), 200);
    }
    public function joined_user_pdf()
    {
        $data['joined_user'] = app('firebase.firestore')->database()->collection('users')->where('status', '=', 'accepted')->documents();
        $filename = 'alluser.pdf';
        $pdf = PDF::loadView('joinedusers', $data);
        return $pdf->download('alluser.pdf');
    }
    public function joined_user_paid_pdf()
    {
        $data['joined_user'] = app('firebase.firestore')->database()->collection('users')->where('paymentType', '!=', '')->documents();
        $filename = 'paid_user.pdf';
        $pdf = PDF::loadView('joinedusers', $data);
        return $pdf->download('paid_user.pdf');
    }
    public function joined_user_unpaid_pdf()
    {
        $data['joined_user'] = app('firebase.firestore')->database()->collection('users')->where('paymentType', '==', '')->documents();
        $filename = 'unpaid.pdf';
        $pdf = PDF::loadView('joinedusers', $data);
        return $pdf->download('unpaid.pdf');
    }
    public function joined_user_pdf_view()
    {
        $joined_user = app('firebase.firestore')->database()->collection('users')->where('status', '=', 'accepted')->documents();
        return view('joinedusers', compact('joined_user'));
    }
    public function payment_users_pdf()
    {
        $events = app('firebase.firestore')->database()->collection('events')->documents();
        $payment_users = array();
        $i = 1;
        foreach ($events as $event) {
            $event_id = $event['event_id'];
            $event_name = $event['name'];
            $event_date = $event['date'];

            $usersFromEvent  = app('firebase.firestore')->database()->collection('events/' . $event_id . '/users')->where('isPaid', '=', FALSE)->documents();
            foreach ($usersFromEvent as $key => $userFromEvent) {
                $payment_type = explode("_", $userFromEvent['paymentType']);
                $payment_users[$i]['name'] = $userFromEvent['name'];
                $event_date_changed =  date('Y-m-d', $event_date);
                $dob =  date('d-m-Y', $userFromEvent['birth']);
                $date = new DateTime($dob);
                $now = new DateTime();
                $interval = $now->diff($date);
                $payment_users[$i]['event_name'] = $event_name;
                $payment_users[$i]['event_date'] = $event_date_changed;
                $payment_users[$i]['years'] = $interval->y;
                $payment_users[$i]['img'] = $userFromEvent['imageUrl'];
                $payment_users[$i]['dob'] = $dob;
                $payment_users[$i]['city'] = $userFromEvent['city'];
                $payment_users[$i]['height'] = $userFromEvent['height'];
                $payment_users[$i]['gender'] = $userFromEvent['gender'];
                $payment_users[$i]['shirt'] = $userFromEvent['shirt'];
                $payment_users[$i]['short'] = $userFromEvent['short'];
                $payment_users[$i]['shose'] = $userFromEvent['shose'];
                $payment_users[$i]['custom_name'] = $userFromEvent['custom_name'];
                $payment_users[$i]['user_id'] = $userFromEvent['id'];
                $payment_users[$i]['event_id'] = $event_id;

                $payment_users[$i]['price'] = $userFromEvent['price'];
                $payment_users[$i]['payment_type'] = (isset($payment_type[1])) ? $payment_type[1] : '';
                $i++;
            }
        }
        $data['payment_users'] = $payment_users;
        $pdf = PDF::loadView('paymentsuser', $data);

        return $pdf->download('payment_users.pdf');
    }
    public function paid_users_pdf()
    {
        $events = app('firebase.firestore')->database()->collection('events')->documents();
        $j = 1;
        $paid_users = array();
        foreach ($events as $e_event) {
            $e_event_id = $e_event['event_id'];
            $e_event_name = $e_event['name'];
            $e_event_date = $e_event['date'];
            $e_usersFromEvent  = app('firebase.firestore')->database()->collection('events/' . $e_event_id . '/users')->where('isPaid', '=', TRUE)->documents();
            foreach ($e_usersFromEvent as $key => $e_userFromEvent) {
                $payment_type = explode("_", $e_userFromEvent['paymentType']);
                $paid_users[$j]['name'] = $e_userFromEvent['name'];
                $event_date_changed =  date('Y-m-d', $e_event_date);
                $dob =  date('d-m-Y', $e_userFromEvent['birth']);
                $date = new DateTime($dob);
                $now = new DateTime();
                $interval = $now->diff($date);
                $paid_users[$j]['years'] = $interval->y;
                $paid_users[$j]['even_name'] = $e_event_name;
                $paid_users[$j]['event_date'] = $event_date_changed;
                $paid_users[$j]['img'] = $e_userFromEvent['imageUrl'];
                $paid_users[$j]['dob'] = $dob;
                $paid_users[$j]['city'] = $e_userFromEvent['city'];
                $paid_users[$j]['height'] = $e_userFromEvent['height'];
                $paid_users[$j]['gender'] = $e_userFromEvent['gender'];
                $paid_users[$j]['shirt'] = $e_userFromEvent['shirt'];
                $paid_users[$j]['short'] = $e_userFromEvent['short'];
                $paid_users[$j]['shose'] = $e_userFromEvent['shose'];
                $paid_users[$j]['price'] = $e_userFromEvent['price'];
                $paid_users[$j]['custom_name'] = $e_userFromEvent['custom_name'];
                $paid_users[$j]['user_id'] = $e_userFromEvent['id'];
                $paid_users[$j]['event_id'] = $e_event_id;
                $paid_users[$j]['payment_type'] = (isset($payment_type[1])) ? $payment_type[1] : '';
                $j++;
            }
        }
        $data['paid_users'] = $paid_users;
        $pdf = PDF::loadView('paidusers', $data);

        return $pdf->download('paid_users.pdf');
    }
    public function user_event_request_pdf()
    {
        $evenet_id = request()->event;
        $data['usersFromEvent'] = app('firebase.firestore')->database()->collection('events/' . $evenet_id . '/users')->documents();
        $data['event'] = app('firebase.firestore')->database()->collection('events')->document($evenet_id)->snapshot()->data();
        // $usersFromEvent = app('firebase.firestore')->database()->collection('events/' . $evenet_id . '/users')->documents();
        // return view('event_user_pdf', compact('usersFromEvent'));
        $pdf = PDF::loadView('event_user_pdf', $data);
        return $pdf->download('users_request_by_event.pdf');
    }
    public function user_event_request_images()
    {
        $evenet_id = request()->event;
        $events = app('firebase.firestore')->database()->collection('events/' . $evenet_id . '/users')->documents();
        $zip_file = $evenet_id . '.zip';
        $path = public_path('assets/export/' . $evenet_id);
        if (is_dir($path)) {
            array_map('unlink', glob("$path/*.*"));
            rmdir($path);
        }
        mkdir($path, 0777, true);
        $zipPath = $path . '/' . $zip_file;
        $ZIP_ERROR = [
            ZipArchive::ER_EXISTS => 'File already exists.',
            ZipArchive::ER_INCONS => 'Zip archive inconsistent.',
            ZipArchive::ER_INVAL => 'Invalid argument.',
            ZipArchive::ER_MEMORY => 'Malloc failure.',
            ZipArchive::ER_NOENT => 'No such file.',
            ZipArchive::ER_NOZIP => 'Not a zip archive.',
            ZipArchive::ER_OPEN => "Can't open file.",
            ZipArchive::ER_READ => 'Read error.',
            ZipArchive::ER_SEEK => 'Seek error.',
        ];
        $zip = new ZipArchive();
        $result_code = $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        if ($result_code !== TRUE) {
            $msg = isset($ZIP_ERROR[$result_code]) ? $ZIP_ERROR[$result_code] : 'Unknown error.';
            return ['error' => $msg];
            die("An error occurred creating your ZIP file.");
        }
        foreach ($events as $event) {
            if ($event->data()['event_status'] == "approved") {
                $image = $event->data()['imageUrl'];
                // $name = pathinfo(parse_url($image)['path'], PATHINFO_FILENAME);
                $name = $event->data()['name'];
                $ext = pathinfo(parse_url($image)['path'], PATHINFO_EXTENSION);
                $image_name = $name . '.' . $ext;
                $image_path_name = $path . "/" . $image_name;
                try {
                    file_put_contents($image_path_name, fopen($image, 'r'));
                } catch (Exception $e) {
                    dd($e->getMessage());
                }
                $zip->addFile($image_path_name, $image_name);
            }
        }
        $zip->close();
        return response()->download($zipPath);
    }
    public function cities()
    {
        return  $locations = ["אביאל", "אביבים", "אביגדור", "אביחיל", "אביטל", "אביעזר", "אבן מנחם", "אבן ספיר", "אבני איתן", "אבני חפץ", "אבנת", "אדורה", "אדירים", "אדמית", "אדרת", "אודים", "אודם", "אוהד", "אומץ", "אופקים", "אור הנר", "אור יהודה", "אור עקיבא", "אורה", "אורות", "אורטל", "אורים", "אושה", "אחוזם", "אחיה", "אחיהוד", "אחיטוב", "אחיסמך", "אחיעזר", "איבי הנחל", "אייל", "איילת השחר", "אילון", "אילות", "אילניה", "אילת", "איתמר", "איתן", "אל-רום", "אלומות", "אלון", "אלון מורה", "אלון שבות", "אלוני אבא", "אלוני הבשן", "אלונים", "אליעד", "אליפז", "אליפלט", "אלישיב", "אלישמע", "אלמגור", "אלמוג", "אלמוג", "אלעד", "אלעזר", "אלקוש", "אמונים", "אמירים", "אמנון", "אמציה", "אניעם", "אפיק", "אפיקים", "אפק", "ארבל", "ארגמן", "ארגמן", "ארז", "אריאל", "אש קודש", "אשבול", "אשבל", "אשדוד", "אשדות יעקב איחוד", "אשדות יעקב מאוחד", "אשכולות", "אשקלון", "אשתאול", "באר טוביה", "באר מילכה", "באר שבע", "בארות יצחק", "בארותיים", "בארי", "בוסתן הגליל", "בורגתה", "בחן", "בטחה", "ביצרון", "בית אורן", "בית אלעזרי", "בית אלפא", "בית גוברין", "בית גמליאל", "בית הגדי", "בית הלוי", "בית הלל", "בית העמק", "בית הערבה", "בית הערבה", "בית השיטה", "בית זייד", "בית זית", "בית זרע", "בית חגי", "בית חורון", "בית חלקיה", "בית חנן", "בית חנניה", "בית חרות", "בית יהושע", "בית יוסף", "בית ינאי", "בית יצחק", "בית יתיר", "בית יתיר", "בית לחם הגלילית", "בית מאיר", "בית נחמיה", "בית ניר", "בית נקופה", "בית עובד", "בית עוזיאל", "בית עזרא", "בית עריף", "בית קמה", "בית קשת", "בית רימון", "בית שאן", "בית שמש", "בית שערים", "בית שקמה", "ביתן אהרן", "ביתר עילית", "בלפוריה", "בן זכאי", "בן עמי", "בן שמן", "בני ברק", "בני דרום", "בני דרור", "בני עטרות", "בני ציון", "בני ראם", "בניה", "בצרה", "בצת", "בקוע", "בקעות", "בקעות", "בר גיורא", "ברוכין", "ברור חיל", "ברוש", "ברכיה", "ברעם", "ברק", "ברקאי", "ברקן", "ברקת", "בת ים", "בת עין", "בת שלמה", "גאולי תימן", "גאולים", "גאליה", "גבולות", "גבים", "גבע", "גבע בנימין", "גבע כרמל", "גבעולים", "גבעון החדשה", "גבעות", "גבעת ברנר", "גבעת הראל", "גבעת השלושה", "גבעת חיים יחוד", "גבעת חיים מאוחד", "גבעת חן", "גבעת יואב", "גבעת יערים", "גבעת ישעיהו", "גבעת כח", "גבעת נילי", "גבעת עוז", "גבעת שמואל", "גבעת שפירא", "גבעתי", "גבעתיים", "גברעם", "גבת", "גבתון", "גדות", "גדיש", "גונן", "גורן", "גזית", "גזר", "גיאה", "גילת", "גינוסר", "גיתית", "גיתית", "גלאון", "גלגל", "גלגל", "גליל ים", "גלעד", "גמזו", "גן הדרום", "גן השומרון", "גן חיים", "גן יאשיה", "גן שורק", "גן שמואל", "גנות", "גני יוחנן", "גני עם", "גניגר", "גנתון", "געש", "געתון", "גפן", "גרופית", "גשור", "גשר", "גשר הזיו", "גת", "גת רימון", "דבורה", "דביר", "דברת", "דגניה א", "דגניה ב", "דובב", "דולב", "דור", "דורות", "דימונה", "דישון", "דליה", "דלתון", "דן", "דפנה", "דקל", "האון", "הבונים", "הגושרים", "הדר עם", "הוד השרון", "הודיה", "הזורע", "הזורעים", "החותרים", "היוגב", "המעפיל", "הסוללים", "העוגן", "הר ברכה", "הר גילה", "הראל", "הרדוף", "הרצליה", "ורד יריחו", "ורד יריחו", "זבדיאל", "זוהר", "זיקים", "זיתן", "זכריה", "זמרת", "זנוח", "זרועה", "זרחיה", "זרעית", "חבצלת השרון", "חגור", "חדיד", "חדרה", "חוגלה", "חולדה", "חולון", "חולית", "חולתה", "חוסן", "חוקוק", "חורשים", "חזון", "חיבת ציון", "חיננית", "חיפה", "חלמיש", "חלץ", "חמד", "חמדיה", "חמדת", "חמרה", "חמרה", "חניאל", "חניתה", "חנתון", "חפץ חיים", "חפציבה", "חצב", "חצבה", "חצור אשדוד", "חצרים", "חרב לאת", "חרות", "חרמש", "חרשה", "חשמונאים", "טבריה", "טירת יהודה", "טירת כרמל", "טירת צבי", "טל מנשה‎", "טל שחר", "טללים", "טלמון", "טנא עומרים", "טפחות", "יבול", "יבנה", "יגור", "יגל", "יד השמונה", "יד חנה", "יד מרדכי", "יד נתן", "יד רמבם", "יהוד-מונוסון", "יהל", "יובל", "יודפת", "יונתן", "יושיביה", "יזרעאל", "יחד", "יחיעם", "יטבתה", "ייטב", "ייטב", "יכיני", "ינוב", "ינון", "יסודות", "יסעור", "יעד", "יערה", "יפית", "יפית", "יפעת", "יפתח", "יצהר", "יציץ", "יקום", "יקיר", "יקנעם", "יראון", "ירדנה", "ירושלים", "ירחיב", "ירקונה", "ישע", "ישעי", "ישרש", "יתד", "כברי", "כוכב השחר", "כוכב יעקב", "כוכב מיכאל", "כחל", "כיסופים", "כישור", "כמהין", "כנף", "כסלון", "כפר אביב", "כפר אדומים", "כפר אוריה", "כפר אחים", "כפר אלדד", "כפר ביאליק", "כפר בילו", "כפר בלום", "כפר בן נון", "כפר ברוך", "כפר גדעון", "כפר גליקסון", "כפר גלעדי", "כפר דניאל", "כפר האורנים", "כפר החורש", "כפר המכבי", "כפר הנגיד", "כפר הנשיא", "כפר הס", "כפר הראה", "כפר הריף", "כפר ויתקין", "כפר ורבורג", "כפר זיתים", "כפר חושן", "כפר חיטים", "כפר חיים", "כפר חסידים", "כפר חרוב", "כפר טרומן", "כפר ידידיה", "כפר יהושע", "כפר יחזקאל", "כפר יעבץ", "כפר מונש", "כפר מימון", "כפר מלל", "כפר מנחם", "כפר מסריק", "כפר מעש", "כפר מרדכי", "כפר נטר", "כפר סאלד", "כפר סבא", "כפר סירקין", "כפר עזה", "כפר עציון", "כפר עציון", "כפר פינס", "כפר קיש", "כפר רופין", "כפר רות", "כפר שמאי", "כפר שמואל", "כפר תפוח", "כרם בן זמרה", "כרם מהרל", "כרם שלום", "כרמי צור", "כרמיאל", "כרמיה", "כרמים", "כרמל", "כרמל", "לביא", "להב", "להבות הבשן", "להבות חביבה", "לוד", "לוזית", "לוחמי הגטאות", "לוטם", "לוטן", "ליבנה", "לימן", "לכיש", "לפידות", "מאור", "מבוא ביתר", "מבוא דותן", "מבוא חורון", "מבוא חמה", "מבואות יריחו", "מבטחים", "מבקיעים", "מגדים", "מגדל העמק", "מגדל עוז", "מגדל עוז", "מגדלים", "מגידו", "מגל", "מגן", "מגן שאול", "מגרון", "מגשימים", "מדרך עוז", "מודיעין-מכבים-רעות", "מודיעין עילית", "מורן", "מזור", "מזרע", "מחולה", "מחולה", "מחניים", "מחסיה", "מטע", "מי עמי", "מיטב", "מיצד", "מיצר", "מירב", "מירון", "מישר", "מכורה", "מכורה", "מכמורת", "מלאה", "מלילות", "מלכיה", "מנוחה", "מנות", "מנרה", "מסדה", "מסילות", "מסילת ציון", "מסלול", "מעברות", "מעגן", "מעגן מיכאל", "מעוז חיים", "מעון", "מעון", "מעונה", "מעיין ברוך", "מעיין צבי", "מעלה אדומים", "מעלה גלבוע", "מעלה גמלא", "מעלה החמישה", "מעלה חבר", "מעלה לבונה", "מעלה מכמש", "מעלה עמוס", "מעלה שומרון", "מעלות-תרשיחא", "מענית", "מפלסים", "מצובה", "מצליח", "מצפה אביגיל", "מצפה דני", "מצפה חגית‎", "מצפה יריחו‎‎", "מצפה כרמים‎‎", "מצפה עשהאל", "מצפה שלם‎‎", "מצפה שלם", "מצר", "מרגליות", "מרום גולן", "מרחביה", "משאבי שדה", "משגב דב", "משגב עם", "משואה", "משואה", "משואות יצחק", "משכיות", "משמר איילון", "משמר הירדן", "משמר הנגב", "משמר העמק", "משמר השבעה", "משמר השרון", "משמרות", "משמרת", "משען", "מתתיהו", "נאות גולן", "נאות הכיכר", "נאות מרדכי", "נאות סמדר", "נבטים", "נגבה", "נגוהות", "נהורה", "נהלל", "נהריה", "נוב", "נוגה", "נווה אור", "נווה אטיב", "נווה אילן", "נווה איתן", "נווה ארז", "נווה דניאל", "נווה חריף", "נווה ים", "נווה ימין", "נווה ירק", "נווה מבטח", "נווה מיכאל", "נועם", "נופי נחמיה", "נופי פרת", "נופים", "נוקדים", "נורדיה", "נחושה", "נחל עוז", "נחלה", "נחליאל", "נחלים", "נחם", "נחשולים", "נחשון", "נחשונים", "נטועה", "נטור", "נטעים", "נילי", "ניצני עוז", "ניצנים", "ניר אליהו", "ניר בנים", "ניר גלים", "ניר דוד", "ניר חן", "ניר יצחק", "ניר ישראל", "ניר משה", "ניר עוז", "ניר עם", "ניר עציון", "ניר עקיבא", "ניר צבי", "נירים", "נס הרים", "נס ציונה", "נעלה‎‎", "נעמי", "נעמי", "נען", "נערן", "נערן", "נצר סרני", "נצרת עילית", "נריה", "נשר", "נתיב הגדוד", "נתיב הגדוד", "נתיב הלה", "נתיב העשרה", "נתיב השיירה", "נתיבות", "נתניה", "סאסא", "סגולה", "סוסיא", "סופה", "סלעית", "סלעית", "סמר", "סנסנה", "סעד", "סער", "סתריה", "עבדון", "עברון", "עגור", "עדי עד", "עדנים", "עוזה", "עולש", "עופר", "עוצם", "עזריאל", "עזריה", "עזריקם", "עטרת", "עידן", "עין אילה", "עין גב", "עין גדי", "עין דור", "עין הבשור", "עין החורש", "עין המפרץ", "עין הנציב", "עין השופט", "עין השלושה", "עין ורד", "עין זיוון", "עין חצבה", "עין חרוד איחוד", "עין חרוד מאוחד", "עין יהב", "עין יעקב", "עין כרמל", "עין עירון", "עין צורים", "עין שמר", "עין שריד", "עין תמר", "עינב", "עינת", "עכו", "עלומים", "עלי", "עלי זהב", "עלמה", "עלמון", "עמונה", "עמינדב", "עמיעד", "עמיעוז", "עמיקם", "עמיר", "עמקה", "עפולה", "עפרה", "עץ אפרים", "ערד", "ערוגות", "עתניאל", "פארן", "פדואל", "פדויים", "פדיה", "פורת", "פטיש", "פלך", "פלמחים", "פני קדם", "פסגות", "פעמי תשז", "פצאל", "פצאל", "פקיעין החדשה", "פרוד", "פרזון", "פרי גן", "פתח תקווה", "פתחיה", "צאלים", "צבעון", "צובה", "צופים", "צופית", "צופר", "צור משה", "צור נתן", "צוריאל", "ציפורי", "צלפון", "צפריה", "צפרירים", "צפת", "צרופה", "צרעה", "קבוצת יבנה", "קבוצת כנרת", "קבוצת שילר", "קדמת צבי", "קדר", "קדרון", "קדרים", "קוממיות", "קטורה", "קידה", "קלחים", "קליה", "קליה", "קריית אונו", "קריית אתא", "קריית ביאליק", "קריית גת", "קריית ים", "קריית מוצקין", "קריית מלאכי", "קריית נטפים", "קריית ענבים", "קריית שמונה", "קשת", "ראש הנקרה", "ראש העין", "ראש צורים", "ראש צורים", "ראשון לציון", "רבבה", "רבדים", "רביבים", "רביד", "רגבה", "רגבים", "רווחה", "רוויה", "רוחמה", "רועי", "רועי", "רותם", "רחוב", "רחובות", "רחלים", "ריחן", "ריחן", "רימונים", "רינתיה", "רם און", "רמות", "רמות מאיר", "רמות מנשה", "רמות נפתלי", "רמלה", "רמת גן", "רמת דוד", "רמת הכובש", "רמת השופט", "רמת השרון", "רמת יוחנן", "רמת מגשימים", "רמת צבי", "רמת רזיאל", "רמת רחל", "רנן", "רעים", "רעננה", "רשפון", "רשפים", "שאר ישוב", "שבות רחל", "שבי ציון", "שבי שומרון", "שדה אילן", "שדה אליהו", "שדה אליעזר", "שדה בוקר", "שדה דוד", "שדה ורבורג", "שדה יואב", "שדה יעקב", "שדה יצחק", "שדה משה", "שדה נחום", "שדה נחמיה", "שדה ניצן", "שדה עוזיהו", "שדה צבי", "שדות ים", "שדות מיכה", "שדי אברהם", "שדי חמד", "שדי תרומות", "שדמה", "שדמות דבורה", "שדמות מחולה", "שדמות מחולה", "שדרות", "שואבה", "שובה", "שובל", "שומרה", "שומריה", "שוקדה", "שורש", "שזור", "שחר", "שיבולים", "שילה", "שילת", "שלווה", "שלוחות", "שמיר", "שמעה", "שמרת", "שניר", "שעל", "שעלבים", "שער אפרים", "שער הגולן", "שער העמקים", "שערי תקווה", "שפיים", "שפיר", "שפר", "שקד", "שקף", "שרונה", "שריד", "שרשרת", "שתולה", "שתולים", "תאשור", "תדהר", "תובל", "תומר", "תומר", "תימורים", "תירוש", "תל אביב-יפו", "תל יוסף", "תל יצחק", "תל עדשים", "תל קציר", "תלם", "תלמי אליהו", "תלמי אלעזר", "תלמי בילו", "תלמי יוסף", "תלמי יחיאל", "תלמי יפה", "תלמים", "תנובות", "תעוז", "תפרח", "תקומה", "תקוע", "תרום"];
    }
    public function getFilterUsers(Request $request)
    {
        $id = $request->id;
        if ($id == '1') {
            $joined_user = app('firebase.firestore')->database()->collection('users')->where('status', '=', 'accepted')->documents();
            $html = "";
            foreach ($joined_user as $joined) {
                $dob =  date('Y-m-d', $joined['birth']);
                $date = new DateTime($dob);
                $now = new DateTime();
                $interval = $now->diff($date);
                $payment_type = explode("_", $joined['paymentType']);
                $html .= '<div class="card mb-4 mt-4">
                            <div class="card-body">
                                <div class="row mb-2 justify-content-end pt-2" style="width: 100%;margin: 0px;padding-bottom: 10px;">
                                    <div class="col-lg-4 mobileUserView">
                                        <div class="cirlce">
                                            <img width="100%" src="' . $joined['imageUrl'] . '">
                                        </div>
                                        <div>
                                    </div>
                                    </div>
                                    <div class="col-lg-8 text-end mobileUserDetail">
                                        <div class="user_detail">' . $joined['name'] . '</div>
                                        <div class="user_detail">' . $dob . '</div>
                                        <div class="user_detail">' . $joined['city'] . '</div>
                                        <div class="user_detail">' . $joined['height'] . '</div>
                                        <div class="user_detail">' . $joined['gender'] . '</div>
                                        <div class="user_detail">' . $joined['shirt'] . ' ' . $joined['short'] . ' ' . $joined['shose'] . '</div>
                                        <div class="user_detail">' . $joined['custom_name'] . '</div>
                                    </div>
                                </div>
                            </div>
                        </div>';
            }
            $html;
            return response()->json(array('msg' =>  $html), 200);
        } elseif ($id == '2') {
            $joined_user = app('firebase.firestore')->database()->collection('users')->where('paymentType', '!=', '')->documents();
            $html = "";
            foreach ($joined_user as $joined) {
                $dob =  date('Y-m-d', $joined['birth']);
                $date = new DateTime($dob);
                $now = new DateTime();
                $interval = $now->diff($date);
                $payment_type = explode("_", $joined['paymentType']);
                $html .= '<div class="card mb-4 mt-4">
                            <div class="card-body">
                                <div class="row mb-2 justify-content-end pt-2" style="width: 100%;margin: 0px;padding-bottom: 10px;">
                                    <div class="col-lg-4 mobileUserView">
                                        <div class="cirlce">
                                            <img width="100%" src="' . $joined['imageUrl'] . '">
                                        </div>
                                        <div>
                                    </div>
                                    </div>
                                    <div class="col-lg-8 text-end mobileUserDetail">
                                        <div class="user_detail">' . $joined['name'] . '</div>
                                        <div class="user_detail">' . $dob . '</div>
                                        <div class="user_detail">' . $joined['city'] . '</div>
                                        <div class="user_detail">' . $joined['height'] . '</div>
                                        <div class="user_detail">' . $joined['gender'] . '</div>
                                        <div class="user_detail">' . $joined['shirt'] . ' ' . $joined['short'] . ' ' . $joined['shose'] . '</div>
                                        <div class="user_detail">' . $joined['custom_name'] . '</div>
                                    </div>
                                </div>
                            </div>
                        </div>';
            }
            $html;
            return response()->json(array('msg' =>  $html), 200);
        } elseif ($id == '3') {
            $joined_user = app('firebase.firestore')->database()->collection('users')->where('paymentType', '==', '')->documents();
            $html = "";
            foreach ($joined_user as $joined) {
                $dob =  date('Y-m-d', $joined['birth']);
                $date = new DateTime($dob);
                $now = new DateTime();
                $interval = $now->diff($date);
                $payment_type = explode("_", $joined['paymentType']);
                $html .= '<div class="card mb-4 mt-4">
                            <div class="card-body">
                                <div class="row mb-2 justify-content-end pt-2" style="width: 100%;margin: 0px;padding-bottom: 10px;">
                                    <div class="col-lg-4 mobileUserView">
                                        <div class="cirlce">
                                            <img width="100%" src="' . $joined['imageUrl'] . '">
                                        </div>
                                        <div>
                                    </div>
                                    </div>
                                    <div class="col-lg-8 text-end mobileUserDetail">
                                        <div class="user_detail">' . $joined['name'] . '</div>
                                        <div class="user_detail">' . $dob . '</div>
                                        <div class="user_detail">' . $joined['city'] . '</div>
                                        <div class="user_detail">' . $joined['height'] . '</div>
                                        <div class="user_detail">' . $joined['gender'] . '</div>
                                        <div class="user_detail">' . $joined['shirt'] . ' ' . $joined['short'] . ' ' . $joined['shose'] . '</div>
                                        <div class="user_detail">' . $joined['custom_name'] . '</div>
                                    </div>
                                </div>
                            </div>
                        </div>';
            }
            $html;
            return response()->json(array('msg' =>  $html), 200);
        }

        $msg =  $html;
        return response()->json(array('msg' =>  $msg), 200);
    }
}
