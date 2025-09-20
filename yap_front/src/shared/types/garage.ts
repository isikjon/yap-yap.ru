export interface ICar {
  id: number;
  caption: string;
  marka?: string;
  model?: string;
  year?: number;
  body_type?: string;
  engine_value?: string;
  fuel_type?: 'gas' | 'disel';
  vin?: string;
  frame?: string;
  color?: string;
  country?: string;
  wheel?: 'left' | 'right';
  transmission?: 'akpp' | 'mkpp' | 'robot';
  note?: string;
  active?: number;
  to_link?: {
    to_mark?: number;
    to_model?: number;
    to_model_types?: number;
    mark_id?: number;
    model_id?: number;
    model_type_id?: number;
  };
  has_to_link?: boolean;
}

export interface IGetGarageCarsRequest {
  session_token?: string;
}

export interface IGetGarageCarsResponse {
  success: boolean;
  cars: ICar[];
  message?: string;
  error?: string;
}

export interface IAddGarageCarRequest {
  session_token?: string;
  caption: string;
  marka?: string;
  model?: string;
  year?: number;
  body_type?: string;
  engine_value?: string;
  fuel_type?: 'gas' | 'disel';
  vin?: string;
  frame?: string;
  color?: string;
  country?: string;
  wheel?: 'left' | 'right';
  transmission?: 'akpp' | 'mkpp' | 'robot';
  note?: string;
  to_mark?: number;
  to_model?: number;
  to_model_types?: number;
}

export interface IAddGarageCarResponse {
  success: boolean;
  car_id?: number;
  message?: string;
  error?: string;
}

export interface IUpdateGarageCarRequest {
  session_token?: string;
  car_id: number;
  caption?: string;
  marka?: string;
  model?: string;
  year?: number;
  body_type?: string;
  engine_value?: string;
  fuel_type?: 'gas' | 'disel';
  vin?: string;
  frame?: string;
  color?: string;
  country?: string;
  wheel?: 'left' | 'right';
  transmission?: 'akpp' | 'mkpp' | 'robot';
  note?: string;
  active?: number;
}

export interface IUpdateGarageCarResponse {
  success: boolean;
  message?: string;
  error?: string;
}

export interface IDeleteGarageCarRequest {
  session_token?: string;
  car_id: number;
}

export interface IDeleteGarageCarResponse {
  success: boolean;
  message?: string;
  error?: string;
}

export interface ICarFormData {
  caption: string;
  marka: string;
  model: string;
  year: string;
  body_type: string;
  engine_value: string;
  fuel_type: string;
  vin: string;
  frame: string;
  color: string;
  country: string;
  wheel: string;
  transmission: string;
  note: string;
}

export interface ICarSelectOptions {
  fuelTypes: Array<{ id: string; name: string }>;
  wheelPositions: Array<{ id: string; name: string }>;
  transmissionTypes: Array<{ id: string; name: string }>;
  bodyTypes: Array<{ id: string; name: string }>;
  engineValues: Array<{ id: string; name: string }>;
  brands: Array<{ id: string; name: string }>;
}

export interface IToMark {
  id: number;
  name: string;
}

export interface IToModel {
  id: number;
  name: string;
  content?: string;
  display_name?: string;
}

export interface IToModelType {
  id: number;
  name: string;
  engine?: string;
  engine_model?: string;
  engine_horse?: string;
  type_year?: string;
  display_name?: string;
}

export interface IGetToMarksResponse {
  success: boolean;
  marks: IToMark[];
  error?: string;
}

export interface IGetToModelsRequest {
  to_mark: number;
}

export interface IGetToModelsResponse {
  success: boolean;
  models: IToModel[];
  mark_id: number;
  error?: string;
}

export interface IGetToModelTypesRequest {
  to_model: number;
}

export interface IGetToModelTypesResponse {
  success: boolean;
  model_types: IToModelType[];
  model_id: number;
  error?: string;
}

export interface IUpdateCarToLinkRequest {
  session_token?: string;
  car_id: number;
  to_mark?: number;
  to_model?: number;
  to_model_types?: number;
}

export interface IUpdateCarToLinkResponse {
  success: boolean;
  message?: string;
  to_data?: {
    mark_id?: number;
    model_id?: number;
    model_type_id?: number;
  };
  error?: string;
}

export interface IToFormData {
  to_mark: string;
  to_model: string;
  to_model_types: string;
}
