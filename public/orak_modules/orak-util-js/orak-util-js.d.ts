declare class FiMeta {
    ftTxKey?: string;
    ftTxValue?: string;
    ftLnKey?: number;
    static create(txKey: string): FiMeta;
    getTxKeyNtn(): string;
    getTxValueNtn(): string;
    getLnKeyOrMinusOne(): number;
    getLnKey(): number | undefined;
}

declare class FimFiRes {
    static fsBoTknValid(): FiMeta;
    static fsBoResult(): FiMeta;
    static fsRefFdr(): FiMeta;
    static fsRefValue(): FiMeta;
    static fsTxVer(): FiMeta;
    static fsTxMessage(): FiMeta;
    static fsLnErrorCode(): FiMeta;
    static fsTxToken(): FiMeta;
}

declare class FiFetch {
    static postFormData(url: string, data: FormData): Promise<Response>;
    /**
     * Post işlemi sonrası Response promise dönüş verir
     *
     * @param url
     * @param data
     */
    static postToResponse(url: string, data: Record<string, any>): Promise<Response>;
    /**
     * Post işlemi sonrası json promise olarak dönüş verir
     *
     * @param url
     * @param data
     */
    static postToJson(url: string, data: Record<string, any>): Promise<any>;
}

declare class Fkb {
    mapData: Map<string, any>;
    constructor();
    fiPut(txKey: string, value: any): Fkb;
    fiGetAsStringNtn(txKey: string | undefined): string;
    getAsStringNtn(txKey: string | undefined): string;
    fiGet(txKey: string | undefined): any;
    getAsObject(): Record<string, any>;
    addFieldByFiMeta(fiMeta: FiMeta, txValue: any): void;
    /**
     * addFieldByFiMeta shortcut method
     *
     * @param fiMeta
     * @param txValue
     */
    addFieldByFm(fiMeta: FiMeta, txValue: any): void;
    getFieldName(): string;
    isNumber(): boolean;
    hasKey(txKey: string): boolean;
}

declare class FkbList {
    fkbList: Array<Fkb>;
    constructor();
    add(fkb: Fkb): void;
    push(fkb: Fkb): void;
    getFkbListInit(): Array<Fkb>;
    getArray(): Array<Fkb>;
}

/**
 * FiDocExt -> Extend Class For HTMLDocument
 */
declare class FiDocExt {
    /**
     *
     * @param {HTMLDocument} pDoc
     */
    static addClickDropdownAutoClose(pDoc: HTMLDocument): void;
}

declare function fiPostJson(url: string, data: Record<string, any>): Promise<Response>;

declare function fiPostFormData(url: string, data: FormData): Promise<Response>;

/**
 * @typedef {object} OrakSoftUi
 * @property {function} testOrakSoftUi
 * @property {function} fiPostFormData
 * @property {function} fiBsModal
 */
declare const Osjs: {
    testOrakSoftUi: typeof testOrakSoftUi;
    fiPostFormData: typeof fiPostFormData;
    fiPostJson: typeof fiPostJson;
    fiBsModal: typeof fiBsModal;
    FkbList: typeof FkbList;
};

declare class Fkw {
    objValue?: Record<string, any>;
    constructor(objValue: Record<string, any>);
    getFimVal(fim: FiMeta): any;
}

declare class FimFiCol {
    static fcTxDesc(): FiMeta;
    static fcTxPrefix(): FiMeta;
    static fcTxEntityName(): FiMeta;
    static fcTxFieldName(): FiMeta;
    static fcTxFieldType(): FiMeta;
    static fcTxHeader(): FiMeta;
    static fcTxDbField(): FiMeta;
    static fcTxRefField(): FiMeta;
    static fcLnLength(): FiMeta;
    static fcLnPrecision(): FiMeta;
    static fcLnScale(): FiMeta;
    static fcBoNullable(): FiMeta;
    static fcTxIdType(): FiMeta;
    static fcBoTransient(): FiMeta;
    static fcBoUnique(): FiMeta;
    static fcBoUniqGro1(): FiMeta;
    static fcTxDefValue(): FiMeta;
}

declare class FiNumber {
    static orZero(value: number | undefined): number;
    static orMinusOne(value: number | undefined): number;
}

declare class FiString {
    static cropWitDot(musTXTUNVAN: string, arg1: number): string;
    static crop(txValue: string, lnSize: number, txSuffix?: string): string;
    static joinComma(iskProList: any, fnValue: (item: any) => any): any;
    static orEmpty(value: string | undefined): string;
    static isEmpty(ftTxKey: string): boolean;
}

declare function fiPostJsonVal(url: string, data: Record<string, any>): Promise<any>;

declare function fiBsModal(htmlModalContent: string, modalId?: string, closeOnBackdropClick?: boolean): void;

declare function testOrakSoftUi(name: string): string;

export { FiDocExt, FiFetch, FiMeta, FiNumber, FiString, FimFiCol, FimFiRes, Fkb, FkbList, Fkw, Osjs, fiBsModal, fiPostFormData, fiPostJson, fiPostJsonVal, testOrakSoftUi };
