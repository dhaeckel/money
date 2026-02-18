<?php

declare(strict_types=1);

namespace DynCom\Money\Iso4217;

use Haeckel\Money\CurrencyInterface;

enum Currency implements CurrencyInterface
{
    case AdbUnitOfAccount;
    case Afghani;
    case AlgerianDinar;
    case ArabAccountingDinar;
    case ArgentinePeso;
    case ArmenianDram;
    case ArubanFlorin;
    case AustralianDollar;
    case AzerbaijanManat;
    case BahamianDollar;
    case BahrainiDinar;
    case Baht;
    case Balboa;
    case BarbadosDollar;
    case BelarusianRuble;
    case BelizeDollar;
    case BermudianDollar;
    case BolivarSoberano;
    case BolivarDigital;
    case Boliviano;
    case BondMarketsUnitEuropeanCompositeUnit;
    case BondMarketsUnitEuropeanMonetaryUnit;
    case BondMarketsUnitEuropeanUnitOfAccount17;
    case BondMarketsUnitEuropeanUnitOfAccount9;
    case BrazilianReal;
    case BruneiDollar;
    case BulgarianLev;
    case BurundiFranc;
    case CaboVerdeEscudo;
    case CanadianDollar;
    case CaribbeanGuilder;
    case CaymanIslandsDollar;
    case CfaFrancBceao;
    case CfaFrancBeac;
    case CFPFranc;
    case ChileanPeso;
    case ColombianPeso;
    case ComorianFranc;
    case CongoleseFranc;
    case ConvertibleMark;
    case CordobaOro;
    case CostaRicanColon;
    case CubanPeso;
    case CzechKoruna;
    case Dalasi;
    case DanishKrone;
    case Denar;
    case DjiboutiFranc;
    case Dobra;
    case DominicanPeso;
    case Dong;
    case EastCaribbeanDollar;
    case EgyptianPound;
    case ElSalvadorColon;
    case EthiopianBirr;
    case Euro;
    case FalklandIslandsPound;
    case FijiDollar;
    case Forint;
    case GhanaCedi;
    case GibraltarPound;
    case Gold;
    case Gourde;
    case Guarani;
    case GuineanFranc;
    case GuyanaDollar;
    case HongKongDollar;
    case Hryvnia;
    case IcelandKrona;
    case IndianRupee;
    case IndianRupee;
    case IranianRial;
    case IraqiDinar;
    case JamaicanDollar;
    case JordanianDinar;
    case KenyanShilling;
    case Kina;
    case KuwaitiDinar;
    case Kwanza;
    case Kyat;
    case LaoKip;
    case Lari;
    case LebanesePound;
    case Lek;
    case Lempira;
    case Leone;
    case LiberianDollar;
    case LibyanDinar;
    case Lilangeni;
    case Loti;
    case MalagasyAriary;
    case MalawiKwacha;
    case MalaysianRinggit;
    case MauritiusRupee;
    case MexicanPeso;
    case MexicanUnidadDeInversion;
    case MoldovanLeu;
    case MoroccanDirham;
    case MozambiqueMetical;
    case Mvdol;
    case Naira;
    case Nakfa;
    case NamibiaDollar;
    case NepaleseRupee;
    case NewIsraeliSheqel;
    case NewTaiwanDollar;
    case NewZealandDollar;
    case Ngultrum;
    case None;
    case NorthKoreanWon;
    case NorwegianKrone;
    case Ouguiya;
    case Paanga;
    case PakistanRupee;
    case Palladium;
    case Pataca;
    case PesoUruguayo;
    case PhilippinePeso;
    case Platinum;
    case PoundSterling;
    case Pula;
    case QatariRial;
    case Quetzal;
    case Rand;
    case RialOmani;
    case Riel;
    case RomanianLeu;
    case Rufiyaa;
    case Rupiah;
    case RussianRuble;
    case RwandaFranc;
    case SaintHelenaPound;
    case SaudiRiyal;
    case SerbianDinar;
    case SeychellesRupee;
    case Silver;
    case SingaporeDollar;
    case Sol;
    case SolomonIslandsDollar;
    case Som;
    case SomaliShilling;
    case Somoni;
    case SouthSudanesePound;
    case SpecialDrawingRight;
    case SriLankaRupee;
    case Sucre;
    case SudanesePound;
    case SurinamDollar;
    case SwedishKrona;
    case SwissFranc;
    case SyrianPound;
    case Taka;
    case Tala;
    case TanzanianShilling;
    case Tenge;
    case Test;
    case TrinidadAndTobagoDollar;
    case Tugrik;
    case TunisianDinar;
    case TurkishLira;
    case TurkmenistanNewManat;
    case UaeDirham;
    case UgandaShilling;
    case UnidadDeFomento;
    case UnidadDeValorReal;
    case UnidadPrevisional;
    case UruguayPesoEnUnidadesIndexadas;
    case UsDollar;
    case UsDollarNextDay;
    case UzbekistanSum;
    case Vatu;
    case WirEuro;
    case WirFranc;
    case Won;
    case YemeniRial;
    case Yen;
    case YuanRenminbi;
    case ZambianKwacha;
    case ZimbabweGold;
    case Zloty;

    /** @SuppressWarnings(PHPMD.ExcessiveMethodLength) enum case mapping, considered ok */
    public function getAlphaCode(): string
    {
        return match ($this) {
            self::AdbUnitOfAccount => 'XUA',
            self::Afghani => 'AFN',
            self::AlgerianDinar => 'DZD',
            self::ArabAccountingDinar => 'XAD',
            self::ArgentinePeso => 'ARS',
            self::ArmenianDram => 'AMD',
            self::ArubanFlorin => 'AWG',
            self::AustralianDollar => 'AUD',
            self::AzerbaijanManat => 'AZN',
            self::BahamianDollar => 'BSD',
            self::BahrainiDinar => 'BHD',
            self::Baht => 'THB',
            self::Balboa => 'PAB',
            self::BarbadosDollar => 'BBD',
            self::BelarusianRuble => 'BYN',
            self::BelizeDollar => 'BZD',
            self::BermudianDollar => 'BMD',
            self::BolivarSoberano => 'VES',
            self::BolivarDigital => 'VED',
            self::Boliviano => 'BOB',
            self::BondMarketsUnitEuropeanCompositeUnit => 'XBA',
            self::BondMarketsUnitEuropeanMonetaryUnit => 'XBB',
            self::BondMarketsUnitEuropeanUnitOfAccount17 => 'XBD',
            self::BondMarketsUnitEuropeanUnitOfAccount9 => 'XBC',
            self::BrazilianReal => 'BRL',
            self::BruneiDollar => 'BND',
            self::BulgarianLev => 'BGN',
            self::BurundiFranc => 'BIF',
            self::CaboVerdeEscudo => 'CVE',
            self::CanadianDollar => 'CAD',
            self::CaribbeanGuilder => 'XCG',
            self::CaymanIslandsDollar => 'KYD',
            self::CfaFrancBceao => 'XOF',
            self::CfaFrancBeac => 'XAF',
            self::CFPFranc => 'XPF',
            self::ChileanPeso => 'CLP',
            self::ColombianPeso => 'COP',
            self::ComorianFranc => 'KMF',
            self::CongoleseFranc => 'CDF',
            self::ConvertibleMark => 'BAM',
            self::CordobaOro => 'NIO',
            self::CostaRicanColon => 'CRC',
            self::CubanPeso => 'CUP',
            self::CzechKoruna => 'CZK',
            self::Dalasi => 'GMD',
            self::DanishKrone => 'DKK',
            self::Denar => 'MKD',
            self::DjiboutiFranc => 'DJF',
            self::Dobra => 'STN',
            self::DominicanPeso => 'DOP',
            self::Dong => 'VND',
            self::EastCaribbeanDollar => 'XCD',
            self::EgyptianPound => 'EGP',
            self::ElSalvadorColon => 'SVC',
            self::EthiopianBirr => 'ETB',
            self::Euro => 'EUR',
            self::FalklandIslandsPound => 'FKP',
            self::FijiDollar => 'FJD',
            self::Forint => 'HUF',
            self::GhanaCedi => 'GHS',
            self::GibraltarPound => 'GIP',
            self::Gold => 'XAU',
            self::Gourde => 'HTG',
            self::Guarani => 'PYG',
            self::GuineanFranc => 'GNF',
            self::GuyanaDollar => 'GYD',
            self::HongKongDollar => 'HKD',
            self::Hryvnia => 'UAH',
            self::IcelandKrona => 'ISK',
            self::IndianRupee => 'INR',
            self::IranianRial => 'IRR',
            self::IraqiDinar => 'IQD',
            self::JamaicanDollar => 'JMD',
            self::JordanianDinar => 'JOD',
            self::KenyanShilling => 'KES',
            self::Kina => 'PGK',
            self::KuwaitiDinar => 'KWD',
            self::Kwanza => 'AOA',
            self::Kyat => 'MMK',
            self::LaoKip => 'LAK',
            self::Lari => 'GEL',
            self::LebanesePound => 'LBP',
            self::Lek => 'ALL',
            self::Lempira => 'HNL',
            self::Leone => 'SLE',
            self::LiberianDollar => 'LRD',
            self::LibyanDinar => 'LYD',
            self::Lilangeni => 'SZL',
            self::Loti => 'LSL',
            self::MalagasyAriary => 'MGA',
            self::MalawiKwacha => 'MWK',
            self::MalaysianRinggit => 'MYR',
            self::MauritiusRupee => 'MUR',
            self::MexicanPeso => 'MXN',
            self::MexicanUnidadDeInversion => 'MXV',
            self::MoldovanLeu => 'MDL',
            self::MoroccanDirham => 'MAD',
            self::MozambiqueMetical => 'MZN',
            self::Mvdol => 'BOV',
            self::Naira => 'NGN',
            self::Nakfa => 'ERN',
            self::NamibiaDollar => 'NAD',
            self::NepaleseRupee => 'NPR',
            self::NewIsraeliSheqel => 'ILS',
            self::NewTaiwanDollar => 'TWD',
            self::NewZealandDollar => 'NZD',
            self::Ngultrum => 'BTN',
            self::None => 'XXX',
            self::NorthKoreanWon => 'KPW',
            self::NorwegianKrone => 'NOK',
            self::Ouguiya => 'MRU',
            self::Paanga => 'TOP',
            self::PakistanRupee => 'PKR',
            self::Palladium => 'XPD',
            self::Pataca => 'MOP',
            self::PesoUruguayo => 'UYU',
            self::PhilippinePeso => 'PHP',
            self::Platinum => 'XPT',
            self::PoundSterling => 'GBP',
            self::Pula => 'BWP',
            self::QatariRial => 'QAR',
            self::Quetzal => 'GTQ',
            self::Rand => 'ZAR',
            self::RialOmani => 'OMR',
            self::Riel => 'KHR',
            self::RomanianLeu => 'RON',
            self::Rufiyaa => 'MVR',
            self::Rupiah => 'IDR',
            self::RussianRuble => 'RUB',
            self::RwandaFranc => 'RWF',
            self::SaintHelenaPound => 'SHP',
            self::SaudiRiyal => 'SAR',
            self::SerbianDinar => 'RSD',
            self::SeychellesRupee => 'SCR',
            self::Silver => 'XAG',
            self::SingaporeDollar => 'SGD',
            self::Sol => 'PEN',
            self::SolomonIslandsDollar => 'SBD',
            self::Som => 'KGS',
            self::SomaliShilling => 'SOS',
            self::Somoni => 'TJS',
            self::SouthSudanesePound => 'SSP',
            self::SpecialDrawingRight => 'XDR',
            self::SriLankaRupee => 'LKR',
            self::Sucre => 'XSU',
            self::SudanesePound => 'SDG',
            self::SurinamDollar => 'SRD',
            self::SwedishKrona => 'SEK',
            self::SwissFranc => 'CHF',
            self::SyrianPound => 'SYP',
            self::Taka => 'BDT',
            self::Tala => 'WST',
            self::TanzanianShilling => 'TZS',
            self::Tenge => 'KZT',
            self::Test => 'XTS',
            self::TrinidadAndTobagoDollar => 'TTD',
            self::Tugrik => 'MNT',
            self::TunisianDinar => 'TND',
            self::TurkishLira => 'TRY',
            self::TurkmenistanNewManat => 'TMT',
            self::UaeDirham => 'AED',
            self::UgandaShilling => 'UGX',
            self::UnidadDeFomento => 'CLF',
            self::UnidadDeValorReal => 'COU',
            self::UnidadPrevisional => 'UYW',
            self::UruguayPesoEnUnidadesIndexadas => 'UYI',
            self::UsDollar => 'USD',
            self::UsDollarNextDay => 'USN',
            self::UzbekistanSum => 'UZS',
            self::Vatu => 'VUV',
            self::WirEuro => 'CHE',
            self::WirFranc => 'CHW',
            self::Won => 'KRW',
            self::YemeniRial => 'YER',
            self::Yen => 'JPY',
            self::YuanRenminbi => 'CNY',
            self::ZambianKwacha => 'ZMW',
            self::ZimbabweGold => 'ZWG',
            self::Zloty => 'PLN',
        };
    }

    /** @SuppressWarnings(PHPMD.ExcessiveMethodLength) enum case mapping, considered ok */
    public function getNumCode(): string
    {
        return match ($this) {
            self::AdbUnitOfAccount => '965',
            self::Afghani => '971',
            self::AlgerianDinar => '012',
            self::ArabAccountingDinar => '396',
            self::ArgentinePeso => '032',
            self::ArmenianDram => '051',
            self::ArubanFlorin => '533',
            self::AustralianDollar => '036',
            self::AzerbaijanManat => '944',
            self::BahamianDollar => '044',
            self::BahrainiDinar => '048',
            self::Baht => '764',
            self::Balboa => '590',
            self::BarbadosDollar => '052',
            self::BelarusianRuble => '933',
            self::BelizeDollar => '084',
            self::BermudianDollar => '060',
            self::BolivarSoberano => '928',
            self::BolivarDigital => '926',
            self::Boliviano => '068',
            self::BondMarketsUnitEuropeanCompositeUnit => '955',
            self::BondMarketsUnitEuropeanMonetaryUnit => '956',
            self::BondMarketsUnitEuropeanUnitOfAccount17 => '958',
            self::BondMarketsUnitEuropeanUnitOfAccount9 => '957',
            self::BrazilianReal => '986',
            self::BruneiDollar => '096',
            self::BulgarianLev => '975',
            self::BurundiFranc => '108',
            self::CaboVerdeEscudo => '132',
            self::CanadianDollar => '124',
            self::CaribbeanGuilder => '532',
            self::CaymanIslandsDollar => '136',
            self::CfaFrancBceao => '952',
            self::CfaFrancBeac => '950',
            self::CFPFranc => '953',
            self::ChileanPeso => '152',
            self::Test => '963',
            self::ColombianPeso => '170',
            self::ComorianFranc => '174',
            self::CongoleseFranc => '976',
            self::ConvertibleMark => '977',
            self::CordobaOro => '558',
            self::CostaRicanColon => '188',
            self::CubanPeso => '192',
            self::CzechKoruna => '203',
            self::Dalasi => '270',
            self::DanishKrone => '208',
            self::Denar => '807',
            self::DjiboutiFranc => '262',
            self::Dobra => '930',
            self::DominicanPeso => '214',
            self::Dong => '704',
            self::EastCaribbeanDollar => '951',
            self::EgyptianPound => '818',
            self::ElSalvadorColon => '222',
            self::EthiopianBirr => '230',
            self::Euro => '978',
            self::FalklandIslandsPound => '238',
            self::FijiDollar => '242',
            self::Forint => '348',
            self::GhanaCedi => '936',
            self::GibraltarPound => '292',
            self::Gold => '959',
            self::Gourde => '332',
            self::Guarani => '600',
            self::GuineanFranc => '324',
            self::GuyanaDollar => '328',
            self::HongKongDollar => '344',
            self::Hryvnia => '980',
            self::IcelandKrona => '352',
            self::IndianRupee => '356',
            self::IranianRial => '364',
            self::IraqiDinar => '368',
            self::JamaicanDollar => '388',
            self::JordanianDinar => '400',
            self::KenyanShilling => '404',
            self::Kina => '598',
            self::KuwaitiDinar => '414',
            self::Kwanza => '973',
            self::Kyat => '104',
            self::LaoKip => '418',
            self::Lari => '981',
            self::LebanesePound => '422',
            self::Lek => '008',
            self::Lempira => '340',
            self::Leone => '925',
            self::LiberianDollar => '430',
            self::LibyanDinar => '434',
            self::Lilangeni => '748',
            self::Loti => '426',
            self::MalagasyAriary => '969',
            self::MalawiKwacha => '454',
            self::MalaysianRinggit => '458',
            self::MauritiusRupee => '480',
            self::MexicanPeso => '484',
            self::MexicanUnidadDeInversion => '979',
            self::MoldovanLeu => '498',
            self::MoroccanDirham => '504',
            self::MozambiqueMetical => '943',
            self::Mvdol => '984',
            self::Naira => '566',
            self::Nakfa => '232',
            self::NamibiaDollar => '516',
            self::NepaleseRupee => '524',
            self::NewIsraeliSheqel => '376',
            self::NewTaiwanDollar => '901',
            self::NewZealandDollar => '554',
            self::Ngultrum => '064',
            self::NorthKoreanWon => '408',
            self::NorwegianKrone => '578',
            self::Ouguiya => '929',
            self::Paanga => '776',
            self::PakistanRupee => '586',
            self::Palladium => '964',
            self::Pataca => '446',
            self::PesoUruguayo => '858',
            self::PhilippinePeso => '608',
            self::Platinum => '962',
            self::PoundSterling => '826',
            self::Pula => '072',
            self::QatariRial => '634',
            self::Quetzal => '320',
            self::Rand => '710',
            self::RialOmani => '512',
            self::Riel => '116',
            self::RomanianLeu => '946',
            self::Rufiyaa => '462',
            self::Rupiah => '360',
            self::RussianRuble => '643',
            self::RwandaFranc => '646',
            self::SaintHelenaPound => '654',
            self::SaudiRiyal => '682',
            self::SpecialDrawingRight => '960',
            self::SerbianDinar => '941',
            self::SeychellesRupee => '690',
            self::Silver => '961',
            self::SingaporeDollar => '702',
            self::Sol => '604',
            self::SolomonIslandsDollar => '090',
            self::Som => '417',
            self::SomaliShilling => '706',
            self::Somoni => '972',
            self::SouthSudanesePound => '728',
            self::SriLankaRupee => '144',
            self::Sucre => '994',
            self::SudanesePound => '938',
            self::SurinamDollar => '968',
            self::SwedishKrona => '752',
            self::SwissFranc => '756',
            self::SyrianPound => '760',
            self::Taka => '050',
            self::Tala => '882',
            self::TanzanianShilling => '834',
            self::Tenge => '398',
            self::None => '999',
            self::TrinidadAndTobagoDollar => '780',
            self::Tugrik => '496',
            self::TunisianDinar => '788',
            self::TurkishLira => '949',
            self::TurkmenistanNewManat => '934',
            self::UaeDirham => '784',
            self::UgandaShilling => '800',
            self::UnidadDeFomento => '990',
            self::UnidadDeValorReal => '970',
            self::UnidadPrevisional => '927',
            self::UruguayPesoEnUnidadesIndexadas => '940',
            self::UsDollar => '840',
            self::UsDollarNextDay => '997',
            self::UzbekistanSum => '860',
            self::Vatu => '548',
            self::WirEuro => '947',
            self::WirFranc => '948',
            self::Won => '410',
            self::YemeniRial => '886',
            self::Yen => '392',
            self::YuanRenminbi => '156',
            self::ZambianKwacha => '967',
            self::ZimbabweGold => '924',
            self::Zloty => '985',
        };
    }

    /** @SuppressWarnings(PHPMD.ExcessiveMethodLength) enum case mapping, considered ok */
    public function getMinorUnit(): ?int
    {
        return match ($this) {
            self::AdbUnitOfAccount => null,
            self::Afghani => 2,
            self::AlgerianDinar => 2,
            self::ArabAccountingDinar => 2,
            self::ArgentinePeso => 2,
            self::ArmenianDram => 2,
            self::ArubanFlorin => 2,
            self::AustralianDollar => 2,
            self::AzerbaijanManat => 2,
            self::BahamianDollar => 2,
            self::BahrainiDinar => 3,
            self::Baht => 2,
            self::Balboa => 2,
            self::BarbadosDollar => 2,
            self::BelarusianRuble => 2,
            self::BelizeDollar => 2,
            self::BermudianDollar => 2,
            self::BolivarSoberano => 2,
            self::BolivarDigital => 2,
            self::Boliviano => 2,
            self::BondMarketsUnitEuropeanCompositeUnit => null,
            self::BondMarketsUnitEuropeanMonetaryUnit => null,
            self::BondMarketsUnitEuropeanUnitOfAccount17 => null,
            self::BondMarketsUnitEuropeanUnitOfAccount9 => null,
            self::BrazilianReal => 2,
            self::BruneiDollar => 2,
            self::BulgarianLev => 2,
            self::BurundiFranc => 0,
            self::CaboVerdeEscudo => 2,
            self::CanadianDollar => 2,
            self::CaribbeanGuilder => 2,
            self::CaymanIslandsDollar => 2,
            self::CfaFrancBceao => 0,
            self::CfaFrancBeac => 0,
            self::CFPFranc => 0,
            self::ChileanPeso => 0,
            self::Test => null,
            self::ColombianPeso => 2,
            self::ComorianFranc => 0,
            self::CongoleseFranc => 2,
            self::ConvertibleMark => 2,
            self::CordobaOro => 2,
            self::CostaRicanColon => 2,
            self::CubanPeso => 2,
            self::CzechKoruna => 2,
            self::Dalasi => 2,
            self::DanishKrone => 2,
            self::Denar => 2,
            self::DjiboutiFranc => 0,
            self::Dobra => 2,
            self::DominicanPeso => 2,
            self::Dong => 0,
            self::EastCaribbeanDollar => 2,
            self::EgyptianPound => 2,
            self::ElSalvadorColon => 2,
            self::EthiopianBirr => 2,
            self::Euro => 2,
            self::FalklandIslandsPound => 2,
            self::FijiDollar => 2,
            self::Forint => 2,
            self::GhanaCedi => 2,
            self::GibraltarPound => 2,
            self::Gold => null,
            self::Gourde => 2,
            self::Guarani => 0,
            self::GuineanFranc => 0,
            self::GuyanaDollar => 2,
            self::HongKongDollar => 2,
            self::Hryvnia => 2,
            self::IcelandKrona => 0,
            self::IndianRupee => 2,
            self::IranianRial => 2,
            self::IraqiDinar => 3,
            self::JamaicanDollar => 2,
            self::JordanianDinar => 3,
            self::KenyanShilling => 2,
            self::Kina => 2,
            self::KuwaitiDinar => 3,
            self::Kwanza => 2,
            self::Kyat => 2,
            self::LaoKip => 2,
            self::Lari => 2,
            self::LebanesePound => 2,
            self::Lek => 2,
            self::Lempira => 2,
            self::Leone => 2,
            self::LiberianDollar => 2,
            self::LibyanDinar => 3,
            self::Lilangeni => 2,
            self::Loti => 2,
            self::MalagasyAriary => 2,
            self::MalawiKwacha => 2,
            self::MalaysianRinggit => 2,
            self::MauritiusRupee => 2,
            self::MexicanPeso => 2,
            self::MexicanUnidadDeInversion => 2,
            self::MoldovanLeu => 2,
            self::MoroccanDirham => 2,
            self::MozambiqueMetical => 2,
            self::Mvdol => 2,
            self::Naira => 2,
            self::Nakfa => 2,
            self::NamibiaDollar => 2,
            self::NepaleseRupee => 2,
            self::NewIsraeliSheqel => 2,
            self::NewTaiwanDollar => 2,
            self::NewZealandDollar => 2,
            self::Ngultrum => 2,
            self::NorthKoreanWon => 2,
            self::NorwegianKrone => 2,
            self::Ouguiya => 2,
            self::Paanga => 2,
            self::PakistanRupee => 2,
            self::Palladium => null,
            self::Pataca => 2,
            self::PesoUruguayo => 2,
            self::PhilippinePeso => 2,
            self::Platinum => null,
            self::PoundSterling => 2,
            self::Pula => 2,
            self::QatariRial => 2,
            self::Quetzal => 2,
            self::Rand => 2,
            self::RialOmani => 3,
            self::Riel => 2,
            self::RomanianLeu => 2,
            self::Rufiyaa => 2,
            self::Rupiah => 2,
            self::RussianRuble => 2,
            self::RwandaFranc => 2,
            self::SaintHelenaPound => 2,
            self::SaudiRiyal => 2,
            self::SpecialDrawingRight => null,
            self::SerbianDinar => 2,
            self::SeychellesRupee => 2,
            self::Silver => null,
            self::SingaporeDollar => 2,
            self::Sol => 2,
            self::SolomonIslandsDollar => 2,
            self::Som => 2,
            self::SomaliShilling => 2,
            self::Somoni => 2,
            self::SouthSudanesePound => 2,
            self::SriLankaRupee => 2,
            self::Sucre => null,
            self::SudanesePound => 2,
            self::SurinamDollar => 2,
            self::SwedishKrona => 2,
            self::SwissFranc => 2,
            self::SyrianPound => 2,
            self::Taka => 2,
            self::Tala => 2,
            self::TanzanianShilling => 2,
            self::Tenge => 2,
            self::None => null,
            self::TrinidadAndTobagoDollar => 2,
            self::Tugrik => 2,
            self::TunisianDinar => 3,
            self::TurkishLira => 2,
            self::TurkmenistanNewManat => 2,
            self::UaeDirham => 2,
            self::UgandaShilling => 0,
            self::UnidadDeFomento => 4,
            self::UnidadDeValorReal => 2,
            self::UnidadPrevisional => 4,
            self::UruguayPesoEnUnidadesIndexadas => 0,
            self::UsDollar => 2,
            self::UsDollarNextDay => 2,
            self::UzbekistanSum => 2,
            self::Vatu => 0,
            self::WirEuro => 2,
            self::WirFranc => 2,
            self::Won => 0,
            self::YemeniRial => 2,
            self::Yen => 0,
            self::YuanRenminbi => 2,
            self::ZambianKwacha => 2,
            self::ZimbabweGold => 2,
            self::Zloty => 2,
        };
    }

    /** @throws \InvalidArgumentException */
    public function fromAlphaCode(string $alphaCode): self
    {
        foreach (self::cases() as $case) {
            if ($case->getAlphaCode() === $alphaCode) {
                return $case;
            }
        }

        throw new \InvalidArgumentException("Invalid alpha code: {$alphaCode}");
    }

    public function tryFromAlphaCode(string $alphaCode): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->getAlphaCode() === $alphaCode) {
                return $case;
            }
        }

        return null;
    }

    /** @throws \InvalidArgumentException */
    public function fromNumCode(string $numCode): self
    {
        foreach (self::cases() as $case) {
            if ($case->getNumCode() === $numCode) {
                return $case;
            }
        }

        throw new \InvalidArgumentException("Invalid num code: {$numCode}");
    }

    public function tryFromNumCode(string $numCode): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->getNumCode() === $numCode) {
                return $case;
            }
        }

        return null;
    }
}
