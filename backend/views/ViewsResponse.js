export const render = (
  produk,
  responseMessage = "Success",
  responseCode = 200
) => {
  return {
    responseMessage,
    responseCode,
    data: produk,
  };
};

export const renderDetail = (
  produk,
  responseMessage = "Success",
  responseCode = 200
) => {
  return {
    responseMessage,
    responseCode,
    data: produk,
  };
};

export const renderDeleteResponse = (status, message, data = null) => {
  return { status, message, data };
};
