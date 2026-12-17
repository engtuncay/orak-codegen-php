// src/FiCores/FiNumber.ts
var FiNumber = class {
  static orZero(value) {
    if (value == void 0) return 0;
    return value;
  }
  static orMinusOne(value) {
    if (value == void 0) return -1;
    return value;
  }
};

// src/FiCores/FiString.ts
var FiString = class {
  static cropWitDot(musTXTUNVAN, arg1) {
    return this.crop(musTXTUNVAN, arg1, "..");
  }
  static crop(txValue, lnSize, txSuffix = "") {
    if (!txValue) return "";
    return txValue.length > lnSize ? txValue.substring(0, lnSize) + txSuffix : txValue;
  }
  static joinComma(iskProList, fnValue) {
    if (!iskProList || iskProList.length === 0) return "";
    return iskProList.map(fnValue).join(", ");
  }
  static orEmpty(value) {
    if (value == void 0) return "";
    return value;
  }
  static isEmpty(ftTxKey) {
    return ftTxKey == void 0 || ftTxKey == null || ftTxKey.trim() == "";
  }
};

// src/FiContainers/FiMeta.ts
var FiMeta = class _FiMeta {
  ftTxKey;
  //fimTxKey?: string;
  ftTxValue;
  ftLnKey;
  // Static Methods
  static create(txKey) {
    let fiMeta = new _FiMeta();
    fiMeta.ftTxKey = txKey;
    return fiMeta;
  }
  // Getters
  getTxKeyNtn() {
    return FiString.orEmpty(this.ftTxKey);
  }
  getTxValueNtn() {
    return FiString.orEmpty(this.ftTxValue);
  }
  getLnKeyOrMinusOne() {
    return FiNumber.orMinusOne(this.ftLnKey);
  }
  getLnKey() {
    return this.ftLnKey;
  }
};

// src/FiContainers/FiRes.ts
var FimFiRes = class {
  static fsBoTknValid() {
    let fiMeta = FiMeta.create("fsBoTknValid");
    return fiMeta;
  }
  static fsBoResult() {
    let fiMeta = FiMeta.create("fsBoResult");
    return fiMeta;
  }
  static fsRefFdr() {
    let fiMeta = FiMeta.create("fsRefFdr");
    return fiMeta;
  }
  static fsRefValue() {
    let fiMeta = FiMeta.create("fsRefValue");
    return fiMeta;
  }
  static fsTxVer() {
    let fiMeta = FiMeta.create("fsTxVer");
    return fiMeta;
  }
  static fsTxMessage() {
    let fiMeta = FiMeta.create("fsTxMessage");
    return fiMeta;
  }
  static fsLnErrorCode() {
    let fiMeta = FiMeta.create("fsLnErrorCode");
    return fiMeta;
  }
  static fsTxToken() {
    let fiMeta = FiMeta.create("fsTxToken");
    return fiMeta;
  }
};

// src/FiRests/FiFetch.ts
var FiFetch = class {
  static postFormData(url, data) {
    return fetch(url, {
      method: "POST",
      body: data
    });
  }
  /**
   * Post işlemi sonrası Response promise dönüş verir
   *
   * @param url
   * @param data
   */
  static postToResponse(url, data) {
    return fetch(url, {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify(data)
    });
  }
  // JSON POST işlemi için util fonksiyonu
  /**
   * Post işlemi sonrası json promise olarak dönüş verir
   *
   * @param url
   * @param data
   */
  static postToJson(url, data) {
    return fetch(url, {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify(data)
    }).then((response) => response.json());
  }
};

// src/FiContainers/FkbList.ts
var FkbList = class {
  fkbList = [];
  constructor() {
  }
  add(fkb) {
    this.push(fkb);
  }
  push(fkb) {
    this.fkbList.push(fkb);
  }
  getFkbListInit() {
    if (this.fkbList == void 0 || this.fkbList == null) {
      this.fkbList = [];
    }
    return this.fkbList;
  }
  getArray() {
    return this.fkbList;
  }
};

// src/FiComps/FiDocExt.ts
var FiDocExt = class {
  /**
   * 
   * @param {HTMLDocument} pDoc 
   */
  static addClickDropdownAutoClose(pDoc) {
    pDoc.addEventListener("click", (e) => {
      const dropdowns = pDoc.querySelectorAll("[fi-input-type='dropdown-auto']");
      dropdowns.forEach((dropdown) => {
        if (!dropdown.contains(e.target)) {
          dropdown.open = false;
        }
      });
    });
  }
};

// src/FiCores/FiPostJson.ts
function fiPostJson(url, data) {
  return fetch(url, {
    method: "POST",
    headers: {
      "Content-Type": "application/json"
    },
    body: JSON.stringify(data)
  });
}

// src/FiRests/FiPostFormData.ts
function fiPostFormData(url, data) {
  return fetch(url, {
    method: "POST",
    body: data
  });
}

// src/OrakSoftUi.ts
var Osjs = {
  testOrakSoftUi,
  fiPostFormData,
  fiPostJson,
  fiBsModal,
  FkbList
  // diğer fonksiyonlar...
};

// src/FiMeta/FimFiCol.ts
var FimFiCol = class {
  static fcTxDesc() {
    let fiMeta = FiMeta.create("fcTxDesc");
    return fiMeta;
  }
  static fcTxPrefix() {
    let fiMeta = FiMeta.create("fcTxPrefix");
    return fiMeta;
  }
  static fcTxEntityName() {
    let fiMeta = FiMeta.create("fcTxEntityName");
    return fiMeta;
  }
  static fcTxFieldName() {
    let fiMeta = FiMeta.create("fcTxFieldName");
    return fiMeta;
  }
  static fcTxFieldType() {
    let fiMeta = FiMeta.create("fcTxFieldType");
    return fiMeta;
  }
  static fcTxHeader() {
    let fiMeta = FiMeta.create("fcTxHeader");
    return fiMeta;
  }
  static fcTxDbField() {
    let fiMeta = FiMeta.create("fcTxDbField");
    return fiMeta;
  }
  static fcTxRefField() {
    let fiMeta = FiMeta.create("fcTxRefField");
    return fiMeta;
  }
  static fcLnLength() {
    let fiMeta = FiMeta.create("fcLnLength");
    return fiMeta;
  }
  static fcLnPrecision() {
    let fiMeta = FiMeta.create("fcLnPrecision");
    return fiMeta;
  }
  static fcLnScale() {
    let fiMeta = FiMeta.create("fcLnScale");
    return fiMeta;
  }
  static fcBoNullable() {
    let fiMeta = FiMeta.create("fcBoNullable");
    return fiMeta;
  }
  static fcTxIdType() {
    let fiMeta = FiMeta.create("fcTxIdType");
    return fiMeta;
  }
  static fcBoTransient() {
    let fiMeta = FiMeta.create("fcBoTransient");
    return fiMeta;
  }
  static fcBoUnique() {
    let fiMeta = FiMeta.create("fcBoUnique");
    return fiMeta;
  }
  static fcBoUniqGro1() {
    let fiMeta = FiMeta.create("fcBoUniqGro1");
    return fiMeta;
  }
  static fcTxDefValue() {
    let fiMeta = FiMeta.create("fcTxDefValue");
    return fiMeta;
  }
};

// src/FiContainers/Fkb.ts
var Fkb = class {
  mapData = /* @__PURE__ */ new Map();
  constructor() {
  }
  fiPut(txKey, value) {
    this.mapData.set(txKey, value);
    return this;
  }
  fiGetAsStringNtn(txKey) {
    if (txKey == void 0) return "";
    if (this.mapData.has(txKey)) return this.mapData.get(txKey).toString();
    return "";
  }
  getAsStringNtn(txKey) {
    if (txKey == void 0) return "";
    if (this.mapData.has(txKey)) return this.mapData.get(txKey).toString();
    return "";
  }
  fiGet(txKey) {
    if (txKey == void 0) return void 0;
    return this.mapData.get(txKey);
  }
  getAsObject() {
    const obj = {};
    for (const [k, v] of this.mapData.entries()) {
      obj[k] = v;
    }
    return obj;
  }
  addFieldByFiMeta(fiMeta, txValue) {
    this.fiPut(fiMeta.getTxKeyNtn(), txValue);
  }
  /**
   * addFieldByFiMeta shortcut method
   * 
   * @param fiMeta 
   * @param txValue 
   */
  addFieldByFm(fiMeta, txValue) {
    this.addFieldByFiMeta(fiMeta, txValue);
  }
  getFieldName() {
    return this.fiGetAsStringNtn(FimFiCol.fcTxFieldName().ftTxKey);
  }
  isNumber() {
    const fieldType = this.fiGetAsStringNtn(FimFiCol.fcTxFieldType().ftTxKey).toLowerCase();
    return fieldType === "number" || fieldType === "float" || fieldType === "double" || fieldType === "int";
  }
  hasKey(txKey) {
    return this.mapData.has(txKey);
  }
};

// src/FiContainers/Fkw.ts
var Fkw = class {
  objValue;
  constructor(objValue) {
    this.objValue = objValue;
  }
  getFimVal(fim) {
    if (!fim.ftTxKey || FiString.isEmpty(fim.ftTxKey)) return null;
    return this.objValue ? this.objValue[fim.ftTxKey] : null;
  }
};

// src/FiCores/FiPostJsonVal.ts
function fiPostJsonVal(url, data) {
  return fetch(url, {
    method: "POST",
    headers: {
      "Content-Type": "application/json"
    },
    body: JSON.stringify(data)
  }).then((response) => response.json());
}

// src/FiComps/FiBsModal.ts
function fiBsModalInjectHtml(modalId = "logModal", closeOnBackdropClick = true) {
  let dialog = document.getElementById(modalId);
  if (!dialog) {
    const modalBodyId = modalId + "Body";
    dialog = document.createElement("dialog");
    dialog.id = modalId;
    const dialogContent = (
      /*html*/
      `
      <div class="modal-content"> 
        <div class="modal-header">
          <h5 class="modal-title" id="${modalId}Label">Loglar</h5>
          <button type="button" class="btn-close" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="${modalBodyId}"></div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary">Kapat</button>
        </div>
      </div>
    `
    );
    dialog.innerHTML = dialogContent;
    document.body.appendChild(dialog);
    const closeBtn = dialog.querySelector(".btn-close");
    const secondaryBtn = dialog.querySelector(".btn-secondary");
    closeBtn?.addEventListener("click", () => dialog.close());
    secondaryBtn?.addEventListener("click", () => dialog.close());
    if (closeOnBackdropClick) {
      dialog.addEventListener("click", (event) => {
        if (event.target === dialog) {
          dialog.close();
        }
      });
    }
  }
  return modalId + "Body";
}
function fiBsModal(htmlModalContent, modalId = "logModal", closeOnBackdropClick = true) {
  const modalBodyId = fiBsModalInjectHtml(modalId, closeOnBackdropClick);
  const dialog = document.getElementById(modalId);
  const modalBody = document.getElementById(modalBodyId);
  if (modalBody) {
    modalBody.innerHTML = htmlModalContent;
  }
  dialog.showModal();
}

// src/index.ts
function testOrakSoftUi(name) {
  return `Hello, ${name}!`;
}
export {
  FiDocExt,
  FiFetch,
  FiMeta,
  FiNumber,
  FiString,
  FimFiCol,
  FimFiRes,
  Fkb,
  FkbList,
  Fkw,
  Osjs,
  fiBsModal,
  fiPostFormData,
  fiPostJson,
  fiPostJsonVal,
  testOrakSoftUi
};
//# sourceMappingURL=orak-util-js.js.map