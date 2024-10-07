import { Field } from "@/modules/form/lib/field"
import { Model } from "@/modules/form/lib/model"
import { RequiredRule } from "@/modules/form/rules/required"

export class PointsModel extends Model {

    get header (): Field {
        return this.field('header', 'Header', this.initData?.header ?? "")
    }

    get list (): Field {
        return this.field('list', 'List', this.initData?.list ?? "")
    }

	get rules(): any[] {
        return [
            // [[this.header], RequiredRule]
        ]
	}
}
