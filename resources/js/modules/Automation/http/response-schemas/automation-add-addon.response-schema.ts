

import { AutomationNodeType, AutomationExpansionPointsType } from '../../type';

export type AutomationAddAddonSchema = {
    automation:{
        addOns?: AutomationNodeType[],
        expansionPoints?: AutomationExpansionPointsType[]
    }
}

