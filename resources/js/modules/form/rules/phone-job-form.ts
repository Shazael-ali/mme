import { Rule } from "../lib/rule";
import { translate } from "@/lib/metadata";


export class PhoneRule extends Rule {
  get defaultMessage(): string {
    return ` ${translate('Invalid')}` + " {attribute}";
  }

  validate(): Promise<boolean> {
    return new Promise((resolve) => {
      const phoneNumber = this.field.value;

      if (phoneNumber.trim() === "") {
        resolve(true);
        return;
      }

      const regex = /^(?:(?:\+961|00961)?[1-9][0-9]{7})$/;

      if (regex.test(phoneNumber)) {
        resolve(true);
      } else {
        resolve(false);
      }
    });
  }
}